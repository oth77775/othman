<?php require '_top.php';
if (isset($_POST['status'])) { csrf_check(); if (in_array($_POST['status'], ['new', 'processing', 'shipped', 'delivered', 'cancelled'])) q("UPDATE orders SET status=? WHERE id=?", [$_POST['status'], (int)$_POST['id']]); redirect('orders.php'); }
admin_head('Orders');
$rows = q("SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
?>
<div class="box"><h2>Orders</h2><?php if (!$rows) echo '<div class="alert info">No orders yet.</div>'; ?><div style="overflow:auto"><table><tr><th>#</th><th>Customer</th><th>Items</th><th>Total</th><th>Date</th><th>Status</th></tr>
<?php foreach ($rows as $o): ?><tr><td><?= $o['id'] ?></td><td><?= e($o['full_name']) ?><br><small class="muted"><?= e($o['email']) ?> · <?= e($o['phone']) ?><br><?= e($o['address']) ?></small></td>
<td><?php foreach (q("SELECT * FROM order_items WHERE order_id=?", [$o['id']]) as $i) echo e($i['product_name']) . ' × ' . $i['qty'] . '<br>'; ?></td><td><?= money($o['total']) ?></td><td><?= e($o['created_at']) ?></td>
<td><form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach (['new', 'processing', 'shipped', 'delivered', 'cancelled'] as $s) echo "<option " . ($o['status'] === $s ? 'selected' : '') . ">$s</option>"; ?></select></form></td></tr><?php endforeach; ?></table></div></div>
<?php admin_foot(); ?>
