<?php
$title = 'Home'; $active = '';
require 'includes/header.php';
$fams = q("SELECT f.*, (SELECT COUNT(*) FROM products p WHERE p.family_id=f.id) cnt FROM families f ORDER BY f.id")->fetchAll();
$n = count($fams);
$stats = [
  'Perfumes' => q("SELECT COUNT(*) FROM products")->fetchColumn(),
  'Houses' => q("SELECT COUNT(*) FROM brands")->fetchColumn(),
  'Notes' => q("SELECT COUNT(*) FROM notes")->fetchColumn(),
  'Reviews' => q("SELECT COUNT(*) FROM reviews")->fetchColumn(),
];
$rowSql = fn($where, $order = 'p.id DESC') => q(PRODUCT_SELECT . " WHERE $where ORDER BY $order LIMIT 12")->fetchAll();
$rows = [
  ['Arabian houses', 'perfumes.php?region=Arabia', $rowSql("b.region = 'Arabia'", 'rating DESC, p.id DESC')],
  ['Fresh for summer', 'search.php?season=summer', $rowSql("FIND_IN_SET('summer', p.seasons) AND p.price < 150", 'p.longevity DESC')],
  ['Evening & oud', 'perfumes.php?family=oud', $rowSql("f.slug IN ('oud','oriental','leather')", 'p.sillage DESC')],
  ['New arrivals', 'perfumes.php', $rowSql('1', 'p.id DESC')],
];
$markets = [['Russia', 'Russian', '#b03a48'], ['Europe', 'European', '#3b5ba5'], ['USA', 'American', '#2f7f9a'], ['Arabia', 'Arabian', '#a47a1e']];
$cnt = []; foreach (q("SELECT b.region, COUNT(*) c FROM products p JOIN brands b ON b.id=p.brand_id GROUP BY b.region") as $r) $cnt[$r['region']] = $r['c'];
$quotes = q("SELECT r.*, p.id pid, p.name pname, b.name brand FROM reviews r JOIN products p ON p.id=r.product_id JOIN brands b ON b.id=p.brand_id WHERE r.rating >= 5 AND CHAR_LENGTH(r.comment) > 30 ORDER BY r.id DESC LIMIT 3")->fetchAll();
?>
<section class="hero2">
  <div>
    <span class="eyebrow">Perfume · Notes · Intelligence</span>
    <h1>You cannot smell a screen. <em>We read the scent for you.</em></h1>
    <p>Pick a fragrance family, filter by notes, compare houses from Moscow to Riyadh, or tell our AI how you want to feel &mdash; it explains every recommendation.</p>
    <p><a class="btn" href="recommend.php">Find my perfume</a> &nbsp; <a class="btn alt" href="families.php">Explore families</a></p>
  </div>
  <div class="wheel" aria-label="Fragrance family wheel">
    <?php foreach ($fams as $i => $f): ?><a href="perfumes.php?family=<?= e($f['slug']) ?>" style="--c:<?= e($f['color']) ?>;--a:<?= round($i * 360 / $n) ?>deg"><?= e($f['name']) ?></a><?php endforeach; ?>
    <div class="core"><div>Choose<br>your family<small>10 FAMILIES</small></div></div>
  </div>
</section>

<div class="strip"><?php foreach ($stats as $k => $v): ?><div><b><?= number_format($v) ?></b><span><?= e($k) ?></span></div><?php endforeach; ?></div>

<div class="sec-h"><div><span class="eyebrow">Four perfume cultures</span><h2>Shop by market</h2></div></div>
<div class="markets"><?php foreach ($markets as [$k, $lab, $c]): ?><a class="market" style="--c:<?= $c ?>" href="perfumes.php?region=<?= $k ?>"><b><?= $lab ?></b><span><?= (int)($cnt[$k] ?? 0) ?> perfumes</span></a><?php endforeach; ?></div>

<?php foreach ($rows as [$label, $link, $items]): if (!$items) continue; ?>
<div class="sec-h"><h2><?= e($label) ?></h2><a href="<?= e($link) ?>">View all →</a></div>
<div class="scroller"><?php foreach ($items as $p) echo card($p); ?></div>
<?php endforeach; ?>

<?php if ($quotes): ?><div class="sec-h"><div><span class="eyebrow">Community</span><h2>Voices</h2></div></div>
<div class="quotes"><?php foreach ($quotes as $r): ?><div class="quote"><p>&ldquo;<?= e($r['comment']) ?>&rdquo;</p><small><?= e($r['user_name']) ?> on <a href="product.php?id=<?= $r['pid'] ?>"><?= e($r['brand'] . ' ' . $r['pname']) ?></a></small></div><?php endforeach; ?></div><?php endif; ?>

<div class="cta"><span class="eyebrow">Not sure where to start?</span><h2>Describe it. We'll match it.</h2><p>Try: &ldquo;fresh citrus for summer office&rdquo; &middot; &ldquo;عطر عود قوي للشتاء&rdquo; &middot; &ldquo;сладкий для вечеринки&rdquo;</p><a class="btn" href="recommend.php">Open the AI Finder</a></div>
<?php require 'includes/footer.php'; ?>
