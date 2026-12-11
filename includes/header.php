<?php
require_once __DIR__ . '/functions.php';
$title = $title ?? 'Smart Perfume Store';
$active = $active ?? '';
$u = me();
function nav_a($key, $href, $label) { global $active; return '<a href="' . $href . '" class="' . ($active === $key ? 'on' : '') . '">' . $label . '</a>'; }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Smart Perfume Store</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600&display=swap">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="top">
  <div class="wrap bar">
    <a class="logo" href="index.php">SMART <em>PARFUM</em></a>
    <button class="burger" aria-label="Menu" onclick="document.body.classList.toggle('menu')">☰</button>
    <nav class="menu">
      <?= nav_a('perfumes', 'perfumes.php', 'Perfumes') ?>
      <?= nav_a('families', 'families.php', 'Families') ?>
      <?= nav_a('notes', 'notes.php', 'Notes') ?>
      <?= nav_a('finder', 'recommend.php', '✨ AI Finder') ?>
      <?= nav_a('compare', 'compare.php', 'Compare') ?>
      <?= nav_a('about', 'about.php', 'About') ?>
    </nav>
    <div class="tools">
      <button class="icon" id="theme" title="Dark / light" aria-label="Theme">◐</button>
      <button class="icon" id="open-search" title="Search (Ctrl+K)" aria-label="Search">⌕</button>
      <a class="icon" href="cart.php" title="Cart" aria-label="Cart">🛍<?php if (cart_count()): ?><i class="badge"><?= cart_count() ?></i><?php endif; ?></a>
      <?php if ($u): ?>
        <div class="usr"><button class="icon" aria-label="Account">👤</button>
          <div class="dd"><span>Hi, <?= e($u['name']) ?></span><a href="my_orders.php">My orders</a>
          <?php if ($u['role'] === 'admin'): ?><a href="admin/index.php">Admin panel</a><?php endif; ?>
          <a href="logout.php">Logout</a></div></div>
      <?php else: ?><a class="btn small" href="login.php">Login</a><?php endif; ?>
    </div>
  </div>
</header>

<div id="search-modal" hidden>
  <div class="sm-box">
    <div class="sm-in"><span>⌕</span><input id="sm-q" type="text" placeholder="Search perfumes, brands, notes…" autocomplete="off"><button id="sm-x">Cancel</button></div>
    <div id="sm-tools">
      <p class="muted">Or try our popular tools</p>
      <div class="tiles">
        <a href="search.php"><b>Advanced search</b><small>Combine many filters</small></a>
        <a href="search.php#notes"><b>Search by notes</b><small>Include / exclude ingredients</small></a>
        <a href="recommend.php"><b>AI Perfume Finder</b><small>Guided recommendations</small></a>
        <a href="families.php"><b>Fragrance families</b><small>Browse by class</small></a>
        <a href="compare.php"><b>Compare</b><small>Side by side</small></a>
        <a href="perfumes.php?region=Arabia"><b>Arabian perfumes</b><small>Oud &amp; oriental</small></a>
      </div>
    </div>
    <div id="sm-res" class="cols" hidden></div>
    <div class="sm-foot">Press <kbd>Ctrl</kbd> <kbd>K</kbd> to search at any time · <kbd>Esc</kbd> to close</div>
  </div>
</div>
<main class="wrap">
