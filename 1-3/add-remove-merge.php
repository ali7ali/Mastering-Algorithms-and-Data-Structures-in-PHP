<?php
$fruits = ['Apple', 'Banana'];
$fruits[] = 'Cherry';
array_push($fruits, 'Orange', 'Mango');
echo implode(', ', $fruits), "\n";

$last = array_pop($fruits);
$first = array_shift($fruits);
echo "removed: $first and $last\n";

$all = array_merge($fruits, ['Grape', 'Lemon']);
echo implode(', ', $all), "\n";
