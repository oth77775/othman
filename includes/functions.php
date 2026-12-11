<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../connect.php';

const SEASONS   = ['spring' => 'Spring', 'summer' => 'Summer', 'autumn' => 'Autumn', 'winter' => 'Winter'];
const OCCASIONS = ['daily' => 'Daily', 'office' => 'Office', 'date' => 'Date', 'party' => 'Party', 'evening' => 'Evening', 'formal' => 'Formal'];
const REGIONS   = ['Russia' => 'Russian', 'Europe' => 'European', 'USA' => 'American', 'Arabia' => 'Arabian'];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function q($sql, $params = []) { global $pdo; $st = $pdo->prepare($sql); $st->execute($params); return $st; }
function money($n) { return '$' . number_format((float)$n, 2); }
function redirect($url) { header('Location: ' . $url); exit; }

/* ---- CSRF ---- */
function csrf_token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); die('Invalid request (CSRF).');
    }
}

/* ---- Auth ---- */
function me() { return $_SESSION['user'] ?? null; }
function require_login() { if (!me()) { $_SESSION['redirect'] = basename($_SERVER['PHP_SELF']); redirect('login.php'); } }
function require_admin() { if (!me() || me()['role'] !== 'admin') redirect('../login.php'); }

/* ---- Cart (session based, one cart per visitor) ---- */
function cart_items() { return $_SESSION['cart'] ?? []; }
function cart_count() { return array_sum(cart_items()); }

/* ---- Products ---- */
const PRODUCT_SELECT = "SELECT p.*, b.name AS brand, b.region, b.country, f.name AS family, f.slug AS fslug, f.color AS color,
    (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.product_id = p.id) AS rating,
    (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
    FROM products p JOIN brands b ON b.id = p.brand_id JOIN families f ON f.id = p.family_id";

function get_product($id) { return q(PRODUCT_SELECT . " WHERE p.id = ?", [$id])->fetch(); }

function product_img($p) {
    if (!empty($p['image']) && is_file(__DIR__ . '/../' . $p['image'])) return e($p['image']);
    return 'img.php?c=' . urlencode(ltrim($p['color'] ?? '#888', '#'));
}
function product_notes($id) {
    $out = ['top' => [], 'heart' => [], 'base' => []];
    foreach (q("SELECT n.id, n.name, n.category, pn.layer FROM product_notes pn JOIN notes n ON n.id = pn.note_id WHERE pn.product_id = ? ORDER BY n.name", [$id]) as $r) $out[$r['layer']][] = $r;
    return $out;
}
function note_ids($id) { return q("SELECT DISTINCT note_id FROM product_notes WHERE product_id = ?", [$id])->fetchAll(PDO::FETCH_COLUMN); }
function parse_accords($s) { $o = []; foreach (array_filter(explode(',', (string)$s)) as $x) { [$k, $v] = array_pad(explode(':', $x), 2, 50); $o[$k] = (int)$v; } return $o; }
function csv($s) { return array_values(array_filter(array_map('trim', explode(',', (string)$s)))); }
function stars($r) { $r = (float)$r; $f = (int)round($r); return str_repeat('★', $f) . str_repeat('☆', 5 - $f); }
function dots($n) { return str_repeat('●', (int)$n) . str_repeat('○', 5 - (int)$n); }

/* Similar perfumes: content-based filtering using Jaccard similarity of notes + family bonus */
function similar_products($p, $limit = 4) {
    $mine = note_ids($p['id']);
    $map = [];
    foreach (q("SELECT product_id, note_id FROM product_notes WHERE product_id <> ?", [$p['id']]) as $r) $map[$r['product_id']][$r['note_id']] = true;
    $scores = [];
    foreach ($map as $pid => $set) {
        $inter = count(array_intersect($mine, array_keys($set)));
        $union = count(array_unique(array_merge($mine, array_keys($set))));
        $scores[$pid] = $union ? $inter / $union : 0;
    }
    $fam = q("SELECT id, family_id FROM products")->fetchAll(PDO::FETCH_KEY_PAIR);
    foreach ($scores as $pid => $s) if (($fam[$pid] ?? 0) == $p['family_id']) $scores[$pid] = $s + 0.15;
    arsort($scores);
    $res = [];
    foreach (array_slice(array_keys($scores), 0, $limit) as $pid) { $x = get_product($pid); $x['sim'] = min(100, round($scores[$pid] * 100)); $res[] = $x; }
    return $res;
}

function card($p) {
    return '<a class="pcard" style="--c:' . e($p['color']) . '" href="product.php?id=' . (int)$p['id'] . '">'
        . '<div class="glow"><img src="' . product_img($p) . '" alt="' . e($p['name']) . '" loading="lazy"></div>'
        . '<span class="brand">' . e($p['brand']) . '</span><span class="pn">' . e($p['name']) . '</span>'
        . '<div class="meta"><i>' . e($p['family']) . '</i><b>' . money($p['price']) . '</b></div></a>';
}
