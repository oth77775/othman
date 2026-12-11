<?php require '_top.php'; admin_head('Dashboard');
$c = fn($sql) => q($sql)->fetchColumn();
$sales = $c("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'cancelled'");
$byFam = q("SELECT f.name, f.color, COUNT(p.id) c FROM families f LEFT JOIN products p ON p.family_id=f.id GROUP BY f.id ORDER BY c DESC")->fetchAll();
$top = q("SELECT product_name, SUM(qty) q FROM order_items GROUP BY product_name ORDER BY q DESC LIMIT 5")->fetchAll();
$latest = q("SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 5")->fetchAll();
$max = max(1, ...array_column($byFam, 'c'));
?>
<h1>Dashboard</h1>
<div class="stats"><div class="box"><b><?= $c("SELECT COUNT(*) FROM products") ?></b>Products</div><div class="box"><b><?= $c("SELECT COUNT(*) FROM users") ?></b>Users</div><div class="box"><b><?= $c("SELECT COUNT(*) FROM orders") ?></b>Orders</div><div class="box"><b><?= money($sales) ?></b>Sales</div><div class="box"><b><?= $c("SELECT COUNT(*) FROM reviews") ?></b>Reviews</div></div>
<div class="layout" style="grid-template-columns:1fr 1fr">
<div class="box"><h3>Products per fragrance family</h3><?php foreach ($byFam as $f): ?><div class="bar-row" style="--c:<?= e($f['color']) ?>"><span style="width:110px"><?= e($f['name']) ?></span><div><i style="width:<?= $f['c'] / $max * 100 ?>%"></i></div><b><?= $f['c'] ?></b></div><?php endforeach; ?></div>
<div class="box"><h3>Best sellers</h3><?php foreach ($top as $t) echo '<div class="stat"><span>' . e($t['product_name']) . '</span><b>' . (int)$t['q'] . '</b></div>'; if (!$top) echo '<p class="muted">No sales yet.</p>'; ?>
<h3 style="margin-top:20px">Latest orders</h3><?php foreach ($latest as $o) echo '<div class="stat"><span>#' . $o['id'] . ' · ' . e($o['email']) . '</span><b>' . money($o['total']) . '</b></div>'; ?></div></div>
<?php admin_foot(); ?>
