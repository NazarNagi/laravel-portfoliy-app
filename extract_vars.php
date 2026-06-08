<?php
$content = file_get_contents(__DIR__ . '/resources/views/custom/guest/LandingPage/index.blade.php');
preg_match_all('/\{\{(.*?)\}\}/s', $content, $matches1);
preg_match_all('/<\?=\s*(.*?)\s*\?>/s', $content, $matches2);
preg_match_all('/htmlspecialchars\((.*?)\)/s', $content, $matches3);

$all = array_merge($matches1[1], $matches2[1], $matches3[1]);
$all = array_unique(array_map('trim', $all));

echo "DYNAMIC VARIABLES AND EXPRESSIONS IN LandingPage/index.blade.php:\n";
foreach ($all as $m) {
    echo "- $m\n";
}
