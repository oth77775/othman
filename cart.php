<?php
require_once 'includes/functions.php';
if (isset($_POST['update'])) { csrf_check();
    foreach ((array)($_POST['qty'] ?? []) as $id => $n) { $n = (int)$n; if ($n < 1) unset($_SESSION['cart'][(int)$id]); else $_SESSION['cart'][(int)$id] = min(10, $n); }
    redirect('cart.php'); }
if (isset($_GET['delete'])) { unset($_SESSION['cart'][(int)$_GET['delete']]); redirect('cart.php'); }
$title = 'Cart'; $active = '';
require 'includes/header.php';
$items = []; $total = 0;
foreach (cart_items() as $id => $qty) if ($p = get_product($id)) { $p['qty'] = $qty; $p['sub'] = $qty * $p['price']; $total += $p['sub']; $items[] = $p; }
?>
<div class="box"><h2>Shopping cart</h2>
<?php if (!$items): ?><div class="alert info">Your cart is empty. <a href="perfumes.php">Browse perfumes</a></div><?php else: ?>
<form method="post"><?= csrf_field() ?><table><tr><th>Perfume</th><th>Price</th><th style="width:100px">Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach ($items as $p): ?><tr><td><img src="<?= product_img($p) ?>" alt="" style="height:50px;vertical-align:middle"> <a href="product.php?id=<?= $p['id'] ?>"><?= e($p['brand'] . ' ' . $p['name']) ?></a></td><td><?= money($p['price']) ?></td>
<td><input type="number" name="qty[<?= $p['id'] ?>]" value="<?= $p['qty'] ?>" min="0" max="10"></td><td><?= money($p['sub']) ?></td><td><a href="?delete=<?= $p['id'] ?>">✕</a></td></tr><?php endforeach; ?>
<tr><th colspan="3" style="text-align:right">Total</th><th colspan="2"><?= money($total) ?></th></tr></table>
<p><button class="btn alt" name="update" value="1">Update quantities</button> <a class="btn red" href="checkout.php">Checkout →</a></p></form><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
