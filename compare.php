<?php
require_once 'includes/functions.php';
if (isset($_GET['clear'])) { unset($_SESSION['compare']); redirect('compare.php'); }
if (isset($_GET['remove'])) { unset($_SESSION['compare'][(int)$_GET['remove']]); redirect('compare.php'); }
if (isset($_GET['add'])) { $ids = $_SESSION['compare'] ?? []; $ids[(int)$_GET['add']] = (int)$_GET['add']; $_SESSION['compare'] = array_slice($ids, -3, 3, true); redirect('compare.php'); }
$title = 'Compare'; $active = 'compare';
require 'includes/header.php';
$ids = array_values($_SESSION['compare'] ?? []);
$items = []; foreach ($ids as $id) if ($x = get_product($id)) { $x['notes'] = product_notes($id); $items[] = $x; }
$all = q(PRODUCT_SELECT . " ORDER BY b.name, p.name")->fetchAll();
function names($a) { return implode(', ', array_map(fn($n) => $n['name'], $a)) ?: '-'; }
?>
<div class="box"><h2>Compare perfumes</h2>
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap"><select name="add" style="max-width:420px"><?php foreach ($all as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['brand'] . ' - ' . $p['name']) ?></option><?php endforeach; ?></select>
<button class="btn" <?= count($items) >= 3 ? 'title="The oldest will be replaced"' : '' ?>>Add to comparison</button><a class="btn alt" href="?clear=1">Clear</a></form>
<p class="muted">Up to 3 perfumes side by side.</p></div>
<?php if (count($items) < 1): ?><div class="alert info">Add at least two perfumes to compare them.</div><?php else: ?>
<div class="box" style="overflow:auto"><table><tr><th></th><?php foreach ($items as $p): ?><td class="center"><img src="<?= product_img($p) ?>" alt="" style="height:120px"><br><a href="product.php?id=<?= $p['id'] ?>"><b><?= e($p['brand']) ?><br><?= e($p['name']) ?></b></a><br><a href="?remove=<?= $p['id'] ?>" class="muted">remove</a></td><?php endforeach; ?></tr>
<?php $rows = [
 'Price' => fn($p) => money($p['price']), 'Family' => fn($p) => $p['family'], 'Gender' => fn($p) => $p['gender'], 'Year' => fn($p) => $p['year'] ?: '-',
 'Concentration' => fn($p) => $p['concentration'] . ' · ' . $p['size_ml'] . ' ml', 'Market' => fn($p) => $p['country'] . ' (' . (REGIONS[$p['region']] ?? '') . ')',
 'Top notes' => fn($p) => names($p['notes']['top']), 'Heart notes' => fn($p) => names($p['notes']['heart']), 'Base notes' => fn($p) => names($p['notes']['base']),
 'Longevity' => fn($p) => dots($p['longevity']), 'Sillage' => fn($p) => dots($p['sillage']),
 'Seasons' => fn($p) => implode(', ', array_map(fn($s) => SEASONS[$s] ?? $s, csv($p['seasons']))),
 'Occasions' => fn($p) => implode(', ', array_map(fn($s) => OCCASIONS[$s] ?? $s, csv($p['occasions']))),
 'Rating' => fn($p) => $p['rating'] ? stars($p['rating']) . ' ' . $p['rating'] : '-'];
foreach ($rows as $label => $fn): ?><tr><th><?= $label ?></th><?php foreach ($items as $p): ?><td><?= e($fn($p)) ?></td><?php endforeach; ?></tr><?php endforeach; ?></table>
<?php if (count($items) >= 2): $sets = array_map(fn($p) => array_map(fn($n) => $n['name'], array_merge($p['notes']['top'], $p['notes']['heart'], $p['notes']['base'])), $items);
 $common = array_intersect(...$sets); ?><p><b>Notes in common:</b> <?= $common ? e(implode(', ', $common)) : 'none' ?></p><?php endif; ?></div>
<?php endif; require 'includes/footer.php'; ?>
