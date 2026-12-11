<?php
require_once 'includes/functions.php';
require_login();
if (!cart_items()) redirect('cart.php');
$items = []; $total = 0; $err = '';
foreach (cart_items() as $id => $qty) if ($p = get_product($id)) { $p['qty'] = $qty; $total += $qty * $p['price']; $items[] = $p; }
if (isset($_POST['confirm'])) { csrf_check();
    $name = trim($_POST['full_name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $addr = trim($_POST['address'] ?? '');
    if ($name === '' || $phone === '' || $addr === '') $err = 'Please fill in all fields.';
    else {
        global $pdo; $pdo->beginTransaction();
        try {
            q("INSERT INTO orders(user_id,full_name,phone,address,total) VALUES (?,?,?,?,?)", [me()['id'], $name, $phone, $addr, $total]);
            $oid = $pdo->lastInsertId();
            foreach ($items as $p) {
                $ok = q("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?", [$p['qty'], $p['id'], $p['qty']])->rowCount();
                if (!$ok) throw new Exception($p['name'] . ' is out of stock');
                q("INSERT INTO order_items(order_id,product_id,product_name,price,qty) VALUES (?,?,?,?,?)", [$oid, $p['id'], $p['brand'] . ' ' . $p['name'], $p['price'], $p['qty']]);
            }
            $pdo->commit(); unset($_SESSION['cart']); $done = $oid;
        } catch (Exception $ex) { $pdo->rollBack(); $err = $ex->getMessage(); }
    }
}
$title = 'Checkout'; $active = '';
require 'includes/header.php';
?>
<div class="box"><h2>Checkout</h2>
<?php if (isset($done)): ?><div class="alert ok">✔ Order #<?= (int)$done ?> placed successfully. Payment on delivery.</div><a class="btn" href="my_orders.php">My orders</a>
<?php else: ?><?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
<div class="layout"><form method="post"><?= csrf_field() ?><label>Full name</label><input name="full_name" value="<?= e(me()['name']) ?>" required><label>Phone</label><input name="phone" required><label>Address</label><textarea name="address" required></textarea>
<p><button class="btn red" name="confirm" value="1">Confirm order (cash on delivery)</button></p></form>
<div><h3>Summary</h3><?php foreach ($items as $p): ?><div class="stat"><span><?= e($p['name']) ?> × <?= $p['qty'] ?></span><b><?= money($p['qty'] * $p['price']) ?></b></div><?php endforeach; ?><div class="stat"><span>Total</span><b><?= money($total) ?></b></div></div></div><?php endif; ?></div>
<?php require 'includes/footer.php'; ?>
