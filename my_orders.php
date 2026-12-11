<?php
require_once 'includes/functions.php';
require_login();
$title = 'My orders'; $active = '';
require 'includes/header.php';
$orders = q("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC", [me()['id']])->fetchAll();
?>
<div class="box"><h2>My orders</h2><?php if (!$orders) echo '<div class="alert info">No orders yet.</div>'; ?>
<?php foreach ($orders as $o): ?><div class="box" style="background:var(--soft)"><b>Order #<?= $o['id'] ?></b> · <?= e($o['created_at']) ?> · <span class="tag"><?= e($o['status']) ?></span> · <b><?= money($o['total']) ?></b>
<table><?php foreach (q("SELECT * FROM order_items WHERE order_id=?", [$o['id']]) as $i): ?><tr><td><?= e($i['product_name']) ?></td><td>× <?= $i['qty'] ?></td><td><?= money($i['price'] * $i['qty']) ?></td></tr><?php endforeach; ?></table></div><?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>
