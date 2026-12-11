<?php
$title = 'About'; $active = 'about';
require 'includes/header.php';
?>
<div class="box"><h2>About Smart Perfume Store</h2>
<p>Smart Perfume Store is a perfume e-commerce web application that solves the main problem of distance selling in perfumery: <b>the customer cannot smell the product</b>. Instead of smell, the system gives structured information - fragrance family, notes pyramid, accords, longevity, sillage, season and occasion - and an explainable recommendation engine.</p></div>
<div class="layout"><div class="box"><h3>Features</h3><ul>
<li>Classification of perfumes into 10 fragrance families</li><li>Catalogue with filters: family, gender, brand, market, price, sorting, pagination</li>
<li>Advanced search by notes (must contain / must not contain)</li><li>Instant search (Ctrl+K) for perfumes, brands and notes</li>
<li>Side-by-side comparison of up to three perfumes</li><li>AI Perfume Finder (text in English, Arabic, Russian + preferences)</li>
<li>Similar perfumes (content-based filtering)</li><li>Reviews and ratings, shopping cart, checkout, order history</li><li>Admin panel: dashboard, products, orders</li></ul></div>
<div class="box"><h3>Technology</h3><ul><li>PHP 8 (PDO, prepared statements, CSRF protection, password hashing)</li><li>MySQL / MariaDB</li><li>HTML5, CSS3 (responsive, dark mode), vanilla JavaScript</li></ul>
<h3>Markets covered</h3><p>Russian, European, American and Arabian brands - to study the differences between regional perfume markets.</p></div></div>
<?php require 'includes/footer.php'; ?>
