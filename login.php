<?php
require_once 'includes/functions.php';
$err = '';
if (isset($_POST['login'])) { csrf_check();
    $u = q("SELECT * FROM users WHERE email = ?", [trim($_POST['email'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
        $to = $_SESSION['redirect'] ?? ($u['role'] === 'admin' ? 'admin/index.php' : 'index.php'); unset($_SESSION['redirect']);
        redirect(preg_match('/^[a-z_\/]+\.php$/', $to) ? $to : 'index.php');
    }
    $err = 'Invalid email or password.';
}
$title = 'Login'; $active = '';
require 'includes/header.php';
?>
<div style="max-width:440px;margin:30px auto"><div class="box"><h2>Login</h2>
<?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
<form method="post"><?= csrf_field() ?><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required>
<p><button class="btn block" name="login" value="1">Login</button></p></form>
<p class="center muted">No account? <a href="register.php">Create one</a></p>
<p class="muted" style="font-size:12px">Demo: user@store.com / User@1234 · admin@store.com / Admin@1234</p></div></div>
<?php require 'includes/footer.php'; ?>
