<?php
/**
 * Smart recommender (content-based, explainable).
 *  1. Free text is converted to preferences by a keyword dictionary (English / Arabic / Russian).
 *  2. Every perfume gets a weighted match score against the preferences that the user actually specified.
 *  3. Score = earned points / possible points  (so skipping a question never penalises a perfume).
 *  4. Each result carries human-readable reasons - the system explains WHY it was recommended.
 */
const KEYWORDS = [
  // keyword => [type, value]
  'fresh' => ['fam', 'fresh'], 'aquatic' => ['fam', 'fresh'], 'marine' => ['fam', 'fresh'], 'منعش' => ['fam', 'fresh'], 'свеж' => ['fam', 'fresh'],
  'citrus' => ['fam', 'citrus'], 'lemon' => ['fam', 'citrus'], 'حمضي' => ['fam', 'citrus'], 'цитрус' => ['fam', 'citrus'],
  'floral' => ['fam', 'floral'], 'flower' => ['fam', 'floral'], 'rose' => ['fam', 'floral'], 'زهري' => ['fam', 'floral'], 'цвет' => ['fam', 'floral'],
  'woody' => ['fam', 'woody'], 'wood' => ['fam', 'woody'], 'خشبي' => ['fam', 'woody'], 'древес' => ['fam', 'woody'],
  'sweet' => ['fam', 'gourmand'], 'dessert' => ['fam', 'gourmand'], 'gourmand' => ['fam', 'gourmand'], 'حلو' => ['fam', 'gourmand'], 'сладк' => ['fam', 'gourmand'],
  'oud' => ['fam', 'oud'], 'عود' => ['fam', 'oud'], 'уд' => ['fam', 'oud'], 'arabian' => ['fam', 'oud'],
  'oriental' => ['fam', 'oriental'], 'amber' => ['fam', 'oriental'], 'شرقي' => ['fam', 'oriental'], 'восточ' => ['fam', 'oriental'],
  'leather' => ['fam', 'leather'], 'جلد' => ['fam', 'leather'], 'кожа' => ['fam', 'leather'],
  'herbal' => ['fam', 'aromatic'], 'aromatic' => ['fam', 'aromatic'], 'lavender' => ['fam', 'aromatic'],
  'summer' => ['season', 'summer'], 'hot' => ['season', 'summer'], 'صيف' => ['season', 'summer'], 'лет' => ['season', 'summer'],
  'winter' => ['season', 'winter'], 'cold' => ['season', 'winter'], 'شتاء' => ['season', 'winter'], 'зим' => ['season', 'winter'],
  'spring' => ['season', 'spring'], 'ربيع' => ['season', 'spring'], 'весн' => ['season', 'spring'],
  'autumn' => ['season', 'autumn'], 'fall' => ['season', 'autumn'], 'خريف' => ['season', 'autumn'], 'осен' => ['season', 'autumn'],
  'office' => ['occ', 'office'], 'work' => ['occ', 'office'], 'مكتب' => ['occ', 'office'], 'офис' => ['occ', 'office'],
  'party' => ['occ', 'party'], 'club' => ['occ', 'party'], 'حفلة' => ['occ', 'party'], 'вечеринк' => ['occ', 'party'],
  'date' => ['occ', 'date'], 'romantic' => ['occ', 'date'], 'موعد' => ['occ', 'date'], 'свидан' => ['occ', 'date'],
  'evening' => ['occ', 'evening'], 'night' => ['occ', 'evening'], 'مساء' => ['occ', 'evening'], 'вечер' => ['occ', 'evening'],
  'daily' => ['occ', 'daily'], 'everyday' => ['occ', 'daily'], 'يومي' => ['occ', 'daily'], 'повседнев' => ['occ', 'daily'],
  'formal' => ['occ', 'formal'], 'wedding' => ['occ', 'formal'], 'رسمي' => ['occ', 'formal'],
  'strong' => ['int', 3], 'long lasting' => ['int', 3], 'قوي' => ['int', 3], 'сильн' => ['int', 3],
  'light' => ['int', 1], 'subtle' => ['int', 1], 'خفيف' => ['int', 1], 'лёгк' => ['int', 1], 'легк' => ['int', 1],
  'cheap' => ['budget', 50], 'budget' => ['budget', 50], 'رخيص' => ['budget', 50], 'дешев' => ['budget', 50],
  'luxury' => ['budget', 0], 'فاخر' => ['budget', 0],
  'men' => ['gender', 'male'], 'male' => ['gender', 'male'], 'رجالي' => ['gender', 'male'], 'мужск' => ['gender', 'male'],
  'women' => ['gender', 'female'], 'female' => ['gender', 'female'], 'نسائي' => ['gender', 'female'], 'женск' => ['gender', 'female'],
];

function parse_text_prefs($text, $noteNames) {
    $t = mb_strtolower($text); $pref = ['fam' => [], 'season' => [], 'occ' => [], 'notes' => []];
    foreach (KEYWORDS as $kw => [$type, $val]) {
        if (mb_strpos($t, $kw) === false) continue;
        if (in_array($type, ['fam', 'season', 'occ'])) $pref[$type][$val] = true; else $pref[$type] = $val;
    }
    foreach ($noteNames as $id => $nm) if (mb_strlen($nm) > 3 && mb_strpos($t, mb_strtolower($nm)) !== false) $pref['notes'][$id] = true;
    return $pref;
}

/** $pref keys: fam[slug=>1], gender, season, occ, int (1-3), budget (max $), like[ids], dislike[ids] */
function recommend($pref, $limit = 6) {
    $notesOf = [];
    foreach (q("SELECT pn.product_id, pn.note_id, n.name FROM product_notes pn JOIN notes n ON n.id=pn.note_id") as $r) $notesOf[$r['product_id']][$r['note_id']] = $r['name'];
    $out = [];
    foreach (q(PRODUCT_SELECT)->fetchAll() as $p) {
        $earn = 0; $poss = 0; $why = []; $mine = $notesOf[$p['id']] ?? [];
        if (!empty($pref['fam'])) { $poss += 25; if (isset($pref['fam'][$p['fslug']])) { $earn += 25; $why[] = "Belongs to your favourite family: {$p['family']}"; } }
        if (!empty($pref['like'])) {
            $poss += 25; $hit = array_intersect_key($mine, array_flip($pref['like']));
            $earn += 25 * count($hit) / count($pref['like']);
            if ($hit) $why[] = 'Contains notes you love: ' . implode(', ', $hit);
        }
        if (!empty($pref['dislike'])) {
            $bad = array_intersect_key($mine, array_flip($pref['dislike']));
            $poss += 20; if (!$bad) $earn += 20; else $why[] = '⚠ Contains a note you dislike: ' . implode(', ', $bad);
        }
        if (!empty($pref['gender'])) { $poss += 10; if ($p['gender'] === $pref['gender']) { $earn += 10; $why[] = 'Designed for ' . $p['gender']; } elseif ($p['gender'] === 'unisex') { $earn += 7; $why[] = 'Unisex - suits everyone'; } }
        if (!empty($pref['season'])) { $poss += 10; if (in_array($pref['season'], csv($p['seasons']))) { $earn += 10; $why[] = 'Great for ' . $pref['season']; } }
        if (!empty($pref['occ'])) { $poss += 10; if (in_array($pref['occ'], csv($p['occasions']))) { $earn += 10; $why[] = 'Works for: ' . $pref['occ']; } }
        if (!empty($pref['int'])) {
            $poss += 10; $power = ($p['longevity'] + $p['sillage']) / 2; $want = [1 => 2, 2 => 3.5, 3 => 4.75][$pref['int']];
            $earn += max(0, 10 - abs($power - $want) * 4); if (abs($power - $want) <= 0.8) $why[] = 'Matches your preferred intensity';
        }
        if (isset($pref['budget']) && $pref['budget'] > 0) {
            $poss += 10; if ($p['price'] <= $pref['budget']) { $earn += 10; $why[] = 'Within your budget (' . money($p['price']) . ')'; }
            elseif ($p['price'] <= $pref['budget'] * 1.3) $earn += 4;
        }
        if (!$poss) { $poss = 1; $earn = $p['rating'] ? $p['rating'] / 5 : 0.5; $why[] = 'Popular choice'; }
        $p['score'] = round($earn / $poss * 100); $p['why'] = $why;
        $out[] = $p;
    }
    usort($out, fn($a, $b) => $b['score'] <=> $a['score'] ?: ($b['rating'] <=> $a['rating']));
    return array_slice($out, 0, $limit);
}
