<?php
$words = ['php', 'array', 'php', 'key', 'array', 'php'];

$count = [];
foreach ($words as $word) {
    $count[$word] = ($count[$word] ?? 0) + 1;
}

arsort($count);
print_r($count);
