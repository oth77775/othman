<?php
$title = 'Perfumes'; $active = 'perfumes';
require 'includes/header.php';
$families = q("SELECT * FROM families ORDER BY id")->fetchAll();
$brands = q("SELECT * FROM brands ORDER BY name")->fetchAll();
$f = ['family' => $_GET['family'] ?? '', 'gender' => $_GET['gender'] ?? '', 'brand' => (int)($_GET['brand'] ?? 0), 'region' => $_GET['region'] ?? '',
      'q' => trim($_GET['q'] ?? ''), 'max' => (float)($_GET['max'] ?? 0), 'sort' => $_GET['sort'] ?? 'new'];
$w = []; $a = [];
if ($f['family']) { $w[] = 'f.slug = ?'; $a[] = $f['family']; }
if (in_array($f['gender'], ['male', 'female', 'unisex'])) { $w[] = 'p.gender = ?'; $a[] = $f['gender']; }
if ($f['brand']) { $w[] = 'p.brand_id = ?'; $a[] = $f['brand']; }
if (isset(REGIONS[$f['region']])) { $w[] = 'b.region = ?'; $a[] = $f['region']; }
if ($f['q'] !== '') { $w[] = '(p.name LIKE ? OR b.name LIKE ? OR p.description LIKE ?)'; $l = '%' . addcslashes($f['q'], '%_\\') . '%'; array_push($a, $l, $l, $l); }
if ($f['max'] > 0) { $w[] = 'p.price <= ?'; $a[] = $f['max']; }
$order = ['new' => 'p.id DESC', 'price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC', 'name' => 'p.name ASC', 'rating' => 'rating DESC'][$f['sort']] ?? 'p.id DESC';
$where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
$per = 24; $page = max(1, (int)($_GET['page'] ?? 1));
$total = q("SELECT COUNT(*) FROM products p JOIN brands b ON b.id=p.brand_id JOIN families f ON f.id=p.family_id" . $where, $a)->fetchColumn();
$pages = max(1, ceil($total / $per));
$rows = q(PRODUCT_SELECT . $where . " ORDER BY $order LIMIT $per OFFSET " . (($page - 1) * $per), $a)->fetchAll();
$qs = $_GET; unset($qs['page']);
?>
<div class="layout left">
<aside><form class="box" method="get"><h3>Filters</h3>
  <label>Keyword</label><input name="q" value="<?= e($f['q']) ?>" placeholder="Name, brand…">
  <label>Fragrance family</label><select name="family"><option value="">All families</option><?php foreach ($families as $x): ?><option value="<?= e($x['slug']) ?>" <?= $f['family'] === $x['slug'] ? 'selected' : '' ?>><?= e($x['name']) ?></option><?php endforeach; ?></select>
  <label>Gender</label><select name="gender"><option value="">All</option><?php foreach (['male' => 'Male', 'female' => 'Female', 'unisex' => 'Unisex'] as $k => $v): ?><option value="<?= $k ?>" <?= $f['gender'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <label>Market / region</label><select name="region"><option value="">All markets</option><?php foreach (REGIONS as $k => $v): ?><option value="<?= $k ?>" <?= $f['region'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <label>Brand</label><select name="brand"><option value="0">All brands</option><?php foreach ($brands as $b): ?><option value="<?= $b['id'] ?>" <?= $f['brand'] == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?></select>
  <label>Max price ($)</label><input type="number" name="max" min="0" value="<?= $f['max'] ?: '' ?>">
  <label>Sort by</label><select name="sort"><?php foreach (['new' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name', 'rating' => 'Rating'] as $k => $v): ?><option value="<?= $k ?>" <?= $f['sort'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <p><button class="btn block">Apply</button></p><a class="btn alt block" href="perfumes.php">Reset</a>
  <p class="muted"><a href="search.php">Advanced search by notes →</a></p></form></aside>
<section><div class="box"><h2>Perfumes <small class="muted">(<?= $total ?>)</small></h2>
  <?php if (!$rows): ?><div class="alert info">No perfumes match these filters.</div><?php endif; ?>
  <div class="grid"><?php foreach ($rows as $p) echo card($p); ?></div>
  <?php if ($pages > 1): ?><div class="pager"><?php for ($i = 1; $i <= $pages; $i++) echo $i == $page ? "<b>$i</b>" : '<a href="?' . e(http_build_query($qs + ['page' => $i])) . '">' . $i . '</a>'; ?></div><?php endif; ?>
</div></section></div>
<?php require 'includes/footer.php'; ?>
