<?php
$title = 'Notes'; $active = 'notes';
require 'includes/header.php';
$rows = q("SELECT n.*, COUNT(DISTINCT pn.product_id) cnt FROM notes n LEFT JOIN product_notes pn ON pn.note_id=n.id GROUP BY n.id ORDER BY n.category, n.name")->fetchAll();
$by = []; foreach ($rows as $r) $by[$r['category']][] = $r;
?>
<div class="box"><h2>Fragrance notes</h2><p class="muted">Every perfume is built from notes. Click a note to find all perfumes that contain it.</p></div>
<?php foreach ($by as $c => $list): ?><div class="box"><h3 style="text-transform:capitalize"><?= e($c) ?></h3><div class="chips">
<?php foreach ($list as $n): ?><a class="chip" href="search.php?notes[]=<?= $n['id'] ?>"><?= e($n['name']) ?> (<?= $n['cnt'] ?>)</a><?php endforeach; ?></div></div><?php endforeach; ?>
<?php require 'includes/footer.php'; ?>
