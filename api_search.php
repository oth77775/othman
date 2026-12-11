<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
$s = trim($_GET['q'] ?? '');
$like = '%' . addcslashes($s, '%_\\') . '%';
$perfumes = [];
foreach (q(PRODUCT_SELECT . " WHERE p.name LIKE ? OR b.name LIKE ? ORDER BY p.name LIMIT 8", [$like, $like]) as $p)
    $perfumes[] = ['id' => $p['id'], 'name' => $p['name'], 'brand' => $p['brand'], 'img' => product_img($p)];
$brands = q("SELECT id, name, country FROM brands WHERE name LIKE ? ORDER BY name LIMIT 8", [$like])->fetchAll();
$notes  = q("SELECT id, name, category FROM notes WHERE name LIKE ? ORDER BY name LIMIT 8", [$like])->fetchAll();
echo json_encode(compact('perfumes', 'brands', 'notes'), JSON_UNESCAPED_UNICODE);
