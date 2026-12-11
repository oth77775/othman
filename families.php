<?php
$title = 'Fragrance families'; $active = 'families';
require 'includes/header.php';
$fams = q("SELECT f.*, (SELECT COUNT(*) FROM products p WHERE p.family_id=f.id) cnt FROM families f ORDER BY f.id")->fetchAll();
?>
<div class="box"><h2>Fragrance classification</h2>
<p class="muted">The biggest problem of buying perfume online is that the customer cannot smell the product. Perfumery solves this with <b>olfactive families</b> - groups of perfumes that share a dominant character. If you know which family you like, you can choose with confidence.</p></div>
<div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(340px,1fr))">
<?php foreach ($fams as $f):
  $ex = q(PRODUCT_SELECT . " WHERE p.family_id = ? ORDER BY p.id LIMIT 3", [$f['id']])->fetchAll(); ?>
  <div class="box fam-card" style="--c:<?= e($f['color']) ?>;margin:0">
    <h3><?= e($f['name']) ?> <small class="muted">· <?= $f['cnt'] ?> perfumes</small></h3>
    <p><?= e($f['description']) ?></p>
    <p class="muted">Examples: <?= e(implode(', ', array_map(fn($x) => $x['brand'] . ' ' . $x['name'], $ex))) ?></p>
    <a class="btn small" href="perfumes.php?family=<?= e($f['slug']) ?>">Show <?= e($f['name']) ?> perfumes</a>
  </div>
<?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>
