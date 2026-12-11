<?php
require_once 'includes/functions.php';
require_once 'includes/recommender.php';
$title = 'AI Perfume Finder'; $active = 'finder';
$families = q("SELECT * FROM families ORDER BY id")->fetchAll();
$allnotes = q("SELECT * FROM notes ORDER BY category, name")->fetchAll();
$noteNames = array_column($allnotes, 'name', 'id');
$by = []; foreach ($allnotes as $n) $by[$n['category']][] = $n;
$results = null; $pref = null;
if (isset($_POST['go'])) {
    csrf_check();
    $text = trim($_POST['text'] ?? '');
    $pref = parse_text_prefs($text, $noteNames);
    foreach ((array)($_POST['fam'] ?? []) as $s) $pref['fam'][$s] = true;
    $pref['like'] = array_values(array_unique(array_merge(array_map('intval', $_POST['like'] ?? []), array_keys($pref['notes']))));
    $pref['dislike'] = array_map('intval', $_POST['dislike'] ?? []);
    if (in_array($_POST['gender'] ?? '', ['male', 'female'])) $pref['gender'] = $_POST['gender'];
    if (isset(SEASONS[$_POST['season'] ?? ''])) $pref['season'] = $_POST['season'];
    elseif (!empty($pref['season'])) $pref['season'] = array_key_first($pref['season']);
    else unset($pref['season']);
    if (isset(OCCASIONS[$_POST['occ'] ?? ''])) $pref['occ'] = $_POST['occ'];
    elseif (!empty($pref['occ'])) $pref['occ'] = array_key_first($pref['occ']);
    else unset($pref['occ']);
    if (in_array((int)($_POST['int'] ?? 0), [1, 2, 3])) $pref['int'] = (int)$_POST['int'];
    if ((float)($_POST['budget'] ?? 0) > 0) $pref['budget'] = (float)$_POST['budget'];
    $results = recommend($pref, 6);
}
require 'includes/header.php';
?>
<div class="box"><h2>✨ AI Perfume Finder</h2>
<p class="muted">You can't smell a perfume online, so tell us what you like. The engine compares your taste with every perfume's family, notes, season, occasion, intensity and price, and explains each recommendation.</p></div>
<div class="layout"><section>
<form method="post" class="box"><?= csrf_field() ?>
  <label>Describe your ideal perfume (English / العربية / Русский)</label>
  <input name="text" maxlength="200" value="<?= e($_POST['text'] ?? '') ?>" placeholder="e.g. fresh citrus for summer office · عطر عود قوي للشتاء · сладкий для вечеринки">
  <label>Favourite fragrance families</label>
  <div class="chips"><?php foreach ($families as $f): ?><label class="chip" style="--c:<?= e($f['color']) ?>;margin:0"><input type="checkbox" name="fam[]" value="<?= e($f['slug']) ?>" <?= in_array($f['slug'], (array)($_POST['fam'] ?? [])) ? 'checked' : '' ?>><?= e($f['name']) ?></label><?php endforeach; ?></div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px">
    <div><label>For</label><select name="gender"><option value="">Anyone</option><option value="male">Men</option><option value="female">Women</option></select></div>
    <div><label>Season</label><select name="season"><option value="">Any</option><?php foreach (SEASONS as $k => $v) echo "<option value='$k'>$v</option>"; ?></select></div>
    <div><label>Occasion</label><select name="occ"><option value="">Any</option><?php foreach (OCCASIONS as $k => $v) echo "<option value='$k'>$v</option>"; ?></select></div>
    <div><label>Intensity</label><select name="int"><option value="">Any</option><option value="1">Light &amp; subtle</option><option value="2">Moderate</option><option value="3">Strong &amp; long lasting</option></select></div>
    <div><label>Budget (max $)</label><input type="number" name="budget" min="0" placeholder="no limit"></div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
    <div><label>♥ Notes I love</label><div class="sel-note"><?php foreach ($by as $c => $l): ?><h5><?= e($c) ?></h5><div class="chips"><?php foreach ($l as $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="like[]" value="<?= $n['id'] ?>"><?= e($n['name']) ?></label><?php endforeach; ?></div><?php endforeach; ?></div></div>
    <div><label>✘ Notes I dislike</label><div class="sel-note"><?php foreach ($by as $c => $l): ?><h5><?= e($c) ?></h5><div class="chips"><?php foreach ($l as $n): ?><label class="chip" style="margin:0"><input type="checkbox" name="dislike[]" value="<?= $n['id'] ?>"><?= e($n['name']) ?></label><?php endforeach; ?></div><?php endforeach; ?></div></div>
  </div>
  <p><button class="btn red" name="go" value="1">Recommend perfumes</button></p>
</form>
<?php if ($results !== null): ?>
<div class="box"><h2>Your top matches</h2><div class="grid">
<?php foreach ($results as $p): ?><div><?= card($p) ?><p class="center"><span class="match"><?= $p['score'] ?>% match</span> <b><?= money($p['price']) ?></b></p>
  <ul class="reasons"><?php foreach (array_slice($p['why'], 0, 4) as $w) echo '<li>' . e($w) . '</li>'; ?></ul></div><?php endforeach; ?></div></div>
<?php endif; ?></section>
<aside><div class="box"><h3>How it works</h3><ol style="padding-left:18px"><li>Your text is converted to preferences (keywords in 3 languages + note names).</li><li>Each perfume earns points for matching family, loved notes, gender, season, occasion, intensity and budget.</li><li>Disliked notes remove points.</li><li>The score is normalised to 0-100% using only the questions you answered.</li></ol>
<p class="muted">Technique: explainable content-based filtering (weighted scoring + Jaccard similarity on notes for "similar perfumes").</p></div></aside></div>
<?php require 'includes/footer.php'; ?>
