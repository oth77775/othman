<?php require '_top.php';
if (isset($_POST['delete'])) { csrf_check(); q("DELETE FROM products WHERE id=?", [(int)$_POST['delete']]); redirect('products.php'); }
admin_head('Products');
$rows = q(PRODUCT_SELECT . " ORDER BY p.id DESC")->fetchAll();
?>
<div class="box"><h2>Products <a class="btn small" href="product_form.php" style="float:right">+ Add</a></h2>
<div style="overflow:auto"><table><tr><th></th><th>Name</th><th>Family</th><th>Price</th><th>Stock</th><th></th></tr>
<?php foreach ($rows as $p): ?><tr><td><img src="../<?= product_img($p) ?>" style="height:44px" alt=""></td><td><?= e($p['brand'] . ' - ' . $p['name']) ?></td><td><?= e($p['family']) ?></td><td><?= money($p['price']) ?></td><td><?= (int)$p['stock'] ?></td>
<td><a class="btn small alt" href="product_form.php?id=<?= $p['id'] ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return confirm('Delete this product?')"><?= csrf_field() ?><button class="btn small red" name="delete" value="<?= $p['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></table></div></div>
<?php admin_foot(); ?>
