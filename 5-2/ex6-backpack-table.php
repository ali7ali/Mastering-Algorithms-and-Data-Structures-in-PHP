<?php
$items = [['camera', 1, 15], ['book', 3, 20], ['tablet', 4, 30]];
$capacity = 5;

$best = [array_fill(0, $capacity + 1, 0)];
foreach ($items as $i => [$name, $kg, $value]) {
    for ($c = 0; $c <= $capacity; $c++) {
        $skip = $best[$i][$c];
        $take = $kg <= $c ? $value + $best[$i][$c - $kg] : 0;
        $best[$i + 1][$c] = max($skip, $take);
    }
    echo str_pad($name, 8), implode(' ', $best[$i + 1]), "\n";
}
echo 'best value: ', $best[count($items)][$capacity], "\n";
