<?php require '_top.php';
$id = (int)($_GET['id'] ?? 0);
$p = $id ? q("SELECT * FROM products WHERE id=?", [$id])->fetch() : null;
if ($id && !$p) redirect('products.php');
$brands = q("SELECT * FROM brands ORDER BY name")->fetchAll();
$fams = q("SELECT * FROM families ORDER BY id")->fetchAll();
$allnotes = q("SELECT * FROM notes ORDER BY category,name")->fetchAll();
$cur = ['top' => [], 'heart' => [], 'base' => []];
if ($p) foreach (q("SELECT note_id, layer FROM product_notes WHERE product_id=?", [$id]) as $r) $cur[$r['layer']][] = $r['note_id'];
$err = '';
if (isset($_POST['save'])) { csrf_check();
    $f = fn($k) => trim($_POST[$k] ?? '');
    $image = $p['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $info = @getimagesize($_FILES['image']['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime'] ?? ''] ?? null;
        if (!$ext || $_FILES['image']['size'] > 3 * 1024 * 1024) $err = 'Image must be JPG, PNG or WEBP up to 3 MB.';
        else { $image = 'images/' . bin2hex(random_bytes(8)) . '.' . $ext; move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../' . $image); }
    }
    if ($f('name') === '' || (float)$f('price') <= 0) $err = $err ?: 'Name and a positive price are required.';
    if (!$err) {
        $data = [$f('name'), (int)$_POST['brand_id'], (int)$_POST['family_id'], in_array($f('gender'), ['male', 'female', 'unisex']) ? $f('gender') : 'unisex', (int)$f('year') ?: null,
                 $f('concentration'), (int)$f('size_ml') ?: 100, (float)$f('price'), (int)$f('stock'), $f('description'),
                 implode(',', array_intersect((array)($_POST['seasons'] ?? []), array_keys(SEASONS))), implode(',', array_intersect((array)($_POST['occasions'] ?? []), array_keys(OCCASIONS))),
                 max(1, min(5, (int)$f('longevity'))), max(1, min(5, (int)$f('sillage'))), $image];
        if ($p) { q("UPDATE products SET name=?,brand_id=?,family_id=?,gender=?,year=?,concentration=?,size_ml=?,price=?,stock=?,description=?,seasons=?,occasions=?,longevity=?,sillage=?,image=? WHERE id=?", array_merge($data, [$id])); }
        else { q("INSERT INTO products(name,brand_id,family_id,gender,year,concentration,size_ml,price,stock,description,seasons,occasions,longevity,sillage,image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", $data); $id = $pdo->lastInsertId(); }
        q("DELETE FROM product_notes WHERE product_id=?", [$id]); $cat = [];
        foreach (['top', 'heart', 'base'] as $layer) foreach (array_unique(array_map('intval', $_POST[$layer] ?? [])) as $nid) q("INSERT IGNORE INTO product_notes(product_id,note_id,layer) VALUES (?,?,?)", [$id, $nid, $layer]);
        // rebuild accords from the notes' categories
        $w = []; foreach (q("SELECT n.category, pn.layer FROM product_notes pn JOIN notes n ON n.id=pn.note_id WHERE pn.product_id=?", [$id]) as $r) $w[$r['category']] = ($w[$r['category']] ?? 0) + ($r['layer'] === 'top' ? 1 : 1.5);
        arsort($w); $m = max(1, ...($w ?: [1])); $acc = [];
        foreach (array_slice($w, 0, 6, true) as $k => $v) $acc[] = $k . ':' . max(35, round($v / $m * 100));
        q("UPDATE products SET accords=? WHERE id=?", [implode(',', $acc), $id]);
        redirect('products.php');
    }
}
admin_head($p ? 'Edit product' : 'Add product');
$v = fn($k, $d = '') => e($_POST[$k] ?? ($p[$k] ?? $d));
$sel = fn($a, $b) => $a == $b ? 'selected' : '';
?>
<div class="box"><h2><?= $p ? 'Edit product' : 'Add product' ?></h2><?php if ($err) echo '<div class="alert err">' . e($err) . '</div>'; ?>
<form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
<div><label>Name</label><input name="name" value="<?= $v('name') ?>" required></div>
<div><label>Brand</label><select name="brand_id"><?php foreach ($brands as $b) echo '<option value="' . $b['id'] . '" ' . $sel($b['id'], $_POST['brand_id'] ?? ($p['brand_id'] ?? '')) . '>' . e($b['name']) . '</option>'; ?></select></div>
<div><label>Fragrance family</label><select name="family_id"><?php foreach ($fams as $b) echo '<option value="' . $b['id'] . '" ' . $sel($b['id'], $_POST['family_id'] ?? ($p['family_id'] ?? '')) . '>' . e($b['name']) . '</option>'; ?></select></div>
<div><label>Gender</label><select name="gender"><?php foreach (['male', 'female', 'unisex'] as $g) echo "<option $g " . $sel($g, $_POST['gender'] ?? ($p['gender'] ?? 'unisex')) . ">$g</option>"; ?></select></div>
<div><label>Year</label><input type="number" name="year" value="<?= $v('year') ?>"></div><div><label>Concentration</label><input name="concentration" value="<?= $v('concentration', 'EDP') ?>"></div>
<div><label>Size (ml)</label><input type="number" name="size_ml" value="<?= $v('size_ml', 100) ?>"></div><div><label>Price ($)</label><input type="number" step="0.01" name="price" value="<?= $v('price') ?>" required></div>
<div><label>Stock</label><input type="number" name="stock" value="<?= $v('stock', 10) ?>"></div><div><label>Longevity (1-5)</label><input type="number" name="longevity" min="1" max="5" value="<?= $v('longevity', 3) ?>"></div>
<div><label>Sillage (1-5)</label><input type="number" name="sillage" min="1" max="5" value="<?= $v('sillage', 3) ?>"></div><div><label>Image (JPG/PNG/WEBP)</label><input type="file" name="image" accept="image/*"></div></div>
<label>Description</label><textarea name="description"><?= $v('description') ?></textarea>
<label>Seasons</label><div class="chips"><?php foreach (SEASONS as $k => $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="seasons[]" value="<?= $k ?>" <?= in_array($k, csv($p['seasons'] ?? '')) ? 'checked' : '' ?>><?= $n ?></label><?php endforeach; ?></div>
<label>Occasions</label><div class="chips"><?php foreach (OCCASIONS as $k => $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="occasions[]" value="<?= $k ?>" <?= in_array($k, csv($p['occasions'] ?? '')) ? 'checked' : '' ?>><?= $n ?></label><?php endforeach; ?></div>
<?php foreach (['top' => 'Top notes', 'heart' => 'Heart notes', 'base' => 'Base notes'] as $layer => $lab): ?><label><?= $lab ?> (hold Ctrl to select several)</label>
<select name="<?= $layer ?>[]" multiple size="6"><?php foreach ($allnotes as $n) echo '<option value="' . $n['id'] . '" ' . (in_array($n['id'], $cur[$layer]) ? 'selected' : '') . '>' . e($n['name']) . ' (' . e($n['category']) . ')</option>'; ?></select><?php endforeach; ?>
<p><button class="btn" name="save" value="1">Save</button> <a class="btn alt" href="products.php">Cancel</a></p></form></div>
<?php admin_foot(); ?>
