<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
function admin_head($t) { ?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($t) ?> | Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="top"><div class="wrap bar"><a class="logo" href="index.php"><span class="mark">⚙</span><span><b>ADMIN</b> PANEL</span></a>
<nav class="menu"><a href="index.php">Dashboard</a><a href="products.php">Products</a><a href="product_form.php">+ Add product</a><a href="orders.php">Orders</a><a href="../index.php">View store</a></nav>
<div class="tools"><a class="btn small alt" href="../logout.php">Logout</a></div></div></header><main class="wrap"><?php }
function admin_foot() { echo '</main></body></html>'; }
