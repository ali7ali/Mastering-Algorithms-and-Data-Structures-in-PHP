<?php
$prices = [7, 1, 5, 3, 6, 4];

$lowest = INF;
$best = 0;
foreach ($prices as $price) {
    $lowest = min($lowest, $price);
    $best = max($best, $price - $lowest);
}
echo "best profit: $best\n";
