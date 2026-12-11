<?php
require_once 'includes/functions.php';
$p = get_product((int)($_GET['id'] ?? 0));
if (!$p) redirect('perfumes.php');
$msg = '';
if (isset($_POST['add_cart'])) {
    csrf_check();
    $qty = max(1, min(10, (int)($_POST['qty'] ?? 1)));
    $_SESSION['cart'][$p['id']] = min(10, ($_SESSION['cart'][$p['id']] ?? 0) + $qty);
    redirect('cart.php');
}
if (isset($_POST['add_review'])) {
    csrf_check(); require_login();
    $rating = max(1, min(5, (int)$_POST['rating']));
    q("INSERT INTO reviews(product_id,user_id,user_name,rating,comment) VALUES (?,?,?,?,?)", [$p['id'], me()['id'], me()['name'], $rating, trim($_POST['comment'] ?? '')]);
    redirect('product.php?id=' . $p['id'] . '#reviews');
}
if (isset($_POST['compare'])) {
    csrf_check();
    $ids = $_SESSION['compare'] ?? []; $ids[$p['id']] = $p['id']; $_SESSION['compare'] = array_slice($ids, -3, 3, true);
    redirect('compare.php');
}
$title = $p['brand'] . ' ' . $p['name']; $active = 'perfumes';
require 'includes/header.php';
$notes = product_notes($p['id']);
$accords = parse_accords($p['accords']);
$reviews = q("SELECT * FROM reviews WHERE product_id=? ORDER BY id DESC", [$p['id']])->fetchAll();
$similar = similar_products($p);
?>
<div class="prod">
  <div><div class="big" style="--c:<?= e($p['color']) ?>"><img src="<?= product_img($p) ?>" alt="<?= e($p['name']) ?>"></div></div>
  <div>
    <p class="muted"><a href="perfumes.php?brand=<?= $p['brand_id'] ?>"><?= e($p['brand']) ?></a> · <?= e($p['country']) ?> · <?= e(REGIONS[$p['region']] ?? '') ?> market</p>
    <h1><?= e($p['name']) ?> <small class="muted"><?= e($p['concentration']) ?> · <?= (int)$p['size_ml'] ?> ml</small></h1>
    <p><a class="tag fam" style="--c:<?= e($p['color']) ?>" href="perfumes.php?family=<?= e($p['fslug']) ?>"><?= e($p['family']) ?> family</a>
      <span class="tag"><?= e($p['gender']) ?></span><?php if ($p['year']): ?><span class="tag"><?= (int)$p['year'] ?></span><?php endif; ?>
      <span class="rate"><?= $p['rating'] ? stars($p['rating']) . ' ' . $p['rating'] . ' (' . $p['review_count'] . ')' : 'No ratings yet' ?></span></p>
    <p><?= e($p['description']) ?></p>
    <div class="price"><?= money($p['price']) ?></div>
    <form method="post" style="display:flex;gap:8px;max-width:420px;margin:10px 0;flex-wrap:wrap"><?= csrf_field() ?>
      <?php if ($p['stock'] > 0): ?><input type="number" name="qty" value="1" min="1" max="10" style="width:80px"><button class="btn" name="add_cart" value="1">Add to cart</button><?php else: ?><span class="alert err" style="margin:0">Out of stock</span><?php endif; ?>
      <button class="btn alt" name="compare" value="1">⇄ Compare</button></form>
  </div>
</div>

<div class="layout" style="margin-top:20px"><section>
  <div class="box"><h2>Fragrance pyramid</h2><div class="pyr">
    <?php foreach (['top' => 'Top notes', 'heart' => 'Heart notes', 'base' => 'Base notes'] as $k => $lab): ?><div><h4><?= $lab ?></h4><div class="chips"><?php foreach ($notes[$k] as $n): ?><a class="chip" href="search.php?notes[]=<?= $n['id'] ?>"><?= e($n['name']) ?></a><?php endforeach; ?></div></div><?php endforeach; ?></div></div>
  <div class="box"><h2>Reviews</h2>
    <?php if (me()): ?><form method="post"><?= csrf_field() ?><label>Your rating</label><select name="rating"><?php for ($i = 5; $i >= 1; $i--) echo "<option value='$i'>" . stars($i) . "</option>"; ?></select>
      <label>Comment</label><textarea name="comment" required maxlength="1000"></textarea><p><button class="btn" name="add_review" value="1">Post review</button></p></form>
    <?php else: ?><div class="alert info"><a href="login.php">Login</a> to write a review.</div><?php endif; ?>
    <div id="reviews"><?php foreach ($reviews as $r): ?><div class="rev"><div><b><?= e($r['user_name']) ?></b> <span class="rate"><?= stars($r['rating']) ?></span> <small><?= e(substr($r['created_at'], 0, 10)) ?></small><br><?= nl2br(e($r['comment'])) ?></div></div><?php endforeach; ?>
    <?php if (!$reviews) echo '<p class="muted">No reviews yet.</p>'; ?></div></div>
</section><aside>
  <div class="box"><h3>Main accords</h3><?php foreach ($accords as $k => $v): ?><div class="bar-row"><span><?= e($k) ?></span><div><i style="width:<?= $v ?>%"></i></div></div><?php endforeach; ?></div>
  <div class="box"><h3>Performance</h3><div class="stat"><span>Longevity</span><b class="rate"><?= dots($p['longevity']) ?></b></div><div class="stat"><span>Sillage</span><b class="rate"><?= dots($p['sillage']) ?></b></div>
    <p><b>Best seasons:</b> <?php foreach (csv($p['seasons']) as $s) echo '<span class="tag">' . e(SEASONS[$s] ?? $s) . '</span>'; ?></p>
    <p><b>Occasions:</b> <?php foreach (csv($p['occasions']) as $s) echo '<span class="tag">' . e(OCCASIONS[$s] ?? $s) . '</span>'; ?></p></div>
</aside></div>

<div class="box"><h2>You may also like <small class="muted">(content-based: shared notes &amp; family)</small></h2>
<div class="grid"><?php foreach ($similar as $s): ?><div><?= card($s) ?><p class="center"><span class="match"><?= $s['sim'] ?>% similar</span></p></div><?php endforeach; ?></div></div>
<?php require 'includes/footer.php'; ?>
