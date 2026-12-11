<?php
// Generates a bottle illustration (SVG) coloured by fragrance family - used when a product has no uploaded image.
$c = preg_match('/^[0-9a-fA-F]{6}$/', $_GET['c'] ?? '') ? $_GET['c'] : '888888';
header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=86400');
echo <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 160">
<defs><linearGradient id="l" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#$c" stop-opacity=".55"/><stop offset="1" stop-color="#$c"/></linearGradient>
<linearGradient id="g" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity=".7"/><stop offset=".5" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".12"/></linearGradient></defs>
<rect x="48" y="8" width="24" height="22" rx="4" fill="#2b2b2b"/><rect x="52" y="30" width="16" height="10" fill="#cfcfcf"/>
<rect x="22" y="40" width="76" height="106" rx="14" fill="#f4f6f8" stroke="#c9ced3" stroke-width="2"/>
<rect x="28" y="70" width="64" height="70" rx="9" fill="url(#l)"/>
<rect x="28" y="70" width="64" height="70" rx="9" fill="url(#g)"/>
<rect x="38" y="48" width="8" height="90" rx="4" fill="#fff" opacity=".55"/>
</svg>
SVG;
