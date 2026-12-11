<?php
require_once 'includes/functions.php';
$err = ''; $ok = '';
if (isset($_POST['register'])) { csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $pw = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Enter a valid name and email.';
    elseif (strlen($pw) < 6) $err = 'Password must be at least 6 characters.';
    elseif (q("SELECT id FROM users WHERE email=?", [$email])->fetch()) $err = 'This email is already registered.';
    else { q("INSERT INTO users(name,email,password) VALUES (?,?,?)", [$name, $email, password_hash($pw, PASSWORD_DEFAULT)]); $ok = 'Account created. You can login now.'; }
}
$title = 'Register'; $active = '';
require 'includes/header.php';
?>
<div style="max-width:440px;margin:30px auto"><div class="box"><h2>Create account</h2>
<?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; if ($ok) echo '<div class="alert ok">' . e($ok) . ' <a href="login.php">Login</a></div>'; ?>
<form method="post"><?= csrf_field() ?><label>Full name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required minlength="6">
<p><button class="btn block" name="register" value="1">Register</button></p></form></div></div>
<?php require 'includes/footer.php'; ?>
