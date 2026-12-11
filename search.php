<?php
$title = 'Advanced search'; $active = 'perfumes';
require 'includes/header.php';
$families = q("SELECT * FROM families ORDER BY id")->fetchAll();
$allnotes = q("SELECT * FROM notes ORDER BY category, name")->fetchAll();
$by = []; foreach ($allnotes as $n) $by[$n['category']][] = $n;
$inc = array_map('intval', $_GET['notes'] ?? []); $exc = array_map('intval', $_GET['exclude'] ?? []);
$fam = array_map('intval', $_GET['fam'] ?? []);
$gender = $_GET['gender'] ?? ''; $season = $_GET['season'] ?? ''; $occ = $_GET['occasion'] ?? ''; $region = $_GET['region'] ?? ''; $max = (float)($_GET['max'] ?? 0);
$searched = $_GET && count(array_filter($_GET));
$rows = [];
if ($searched) {
  $w = []; $a = [];
  foreach ($inc as $n) { $w[] = 'EXISTS (SELECT 1 FROM product_notes x WHERE x.product_id=p.id AND x.note_id=?)'; $a[] = $n; }
  foreach ($exc as $n) { $w[] = 'NOT EXISTS (SELECT 1 FROM product_notes x WHERE x.product_id=p.id AND x.note_id=?)'; $a[] = $n; }
  if ($fam) { $w[] = 'p.family_id IN (' . implode(',', array_fill(0, count($fam), '?')) . ')'; $a = array_merge($a, $fam); }
  if (in_array($gender, ['male', 'female', 'unisex'])) { $w[] = '(p.gender = ? OR p.gender = "unisex")'; $a[] = $gender; }
  if (isset(SEASONS[$season])) { $w[] = 'FIND_IN_SET(?, p.seasons)'; $a[] = $season; }
  if (isset(OCCASIONS[$occ])) { $w[] = 'FIND_IN_SET(?, p.occasions)'; $a[] = $occ; }
  if (isset(REGIONS[$region])) { $w[] = 'b.region = ?'; $a[] = $region; }
  if ($max > 0) { $w[] = 'p.price <= ?'; $a[] = $max; }
  $rows = q(PRODUCT_SELECT . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . ' ORDER BY p.name', $a)->fetchAll();
}
?>
<form method="get"><div class="layout left">
<aside><div class="box"><h3>Advanced search</h3>
  <label>Fragrance families</label><div class="chips"><?php foreach ($families as $f): ?><label class="chip" style="--c:<?= e($f['color']) ?>;margin:0"><input type="checkbox" name="fam[]" value="<?= $f['id'] ?>" <?= in_array($f['id'], $fam) ? 'checked' : '' ?>><?= e($f['name']) ?></label><?php endforeach; ?></div>
  <label>Gender</label><select name="gender"><option value="">Any</option><option value="male" <?= $gender == 'male' ? 'selected' : '' ?>>Male</option><option value="female" <?= $gender == 'female' ? 'selected' : '' ?>>Female</option></select>
  <label>Season</label><select name="season"><option value="">Any</option><?php foreach (SEASONS as $k => $v): ?><option value="<?= $k ?>" <?= $season == $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <label>Occasion</label><select name="occasion"><option value="">Any</option><?php foreach (OCCASIONS as $k => $v): ?><option value="<?= $k ?>" <?= $occ == $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <label>Market</label><select name="region"><option value="">Any</option><?php foreach (REGIONS as $k => $v): ?><option value="<?= $k ?>" <?= $region == $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <label>Max price ($)</label><input type="number" name="max" value="<?= $max ?: '' ?>">
  <p><button class="btn block">Search</button></p><a class="btn alt block" href="search.php">Reset</a></div></aside>
<section>
  <div class="box" id="notes">
    <h3>Search by notes</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px"><div><label>✔ Must contain</label><div class="sel-note"><?php foreach ($by as $c => $l): ?><h5><?= e($c) ?></h5><div class="chips"><?php foreach ($l as $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="notes[]" value="<?= $n['id'] ?>" <?= in_array($n['id'], $inc) ? 'checked' : '' ?>><?= e($n['name']) ?></label><?php endforeach; ?></div><?php endforeach; ?></div></div>
    <div><label>✘ Must NOT contain</label><div class="sel-note"><?php foreach ($by as $c => $l): ?><h5><?= e($c) ?></h5><div class="chips"><?php foreach ($l as $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="exclude[]" value="<?= $n['id'] ?>" <?= in_array($n['id'], $exc) ? 'checked' : '' ?>><?= e($n['name']) ?></label><?php endforeach; ?></div><?php endforeach; ?></div></div></div>
    <p><button class="btn">Find perfumes</button></p>
  </div>
  <div class="box"><h2>Results <?php if ($searched): ?><small class="muted">(<?= count($rows) ?>)</small><?php endif; ?></h2>
    <?php if (!$searched): ?><div class="alert info">Choose filters and notes, then press Search.</div>
    <?php elseif (!$rows): ?><div class="alert info">No perfume matches all of these conditions. Try removing some notes.</div><?php endif; ?>
    <div class="grid"><?php foreach ($rows as $p) echo card($p); ?></div></div>
</section></div></form>
<?php require 'includes/footer.php'; ?>
