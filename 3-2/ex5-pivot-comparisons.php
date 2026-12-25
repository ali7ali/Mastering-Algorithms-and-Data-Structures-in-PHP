<?php
$comparisons = 0;

function quickSort(array $items, bool $random): array
{
    global $comparisons;
    if (count($items) <= 1) {
        return $items;
    }
    $key = $random ? array_rand($items) : 0;
    $pivot = $items[$key];
    unset($items[$key]);
    $left = $right = [];
    foreach ($items as $item) {
        $comparisons++;
        if ($item < $pivot) {
            $left[] = $item;
        } else {
            $right[] = $item;
        }
    }
    return array_merge(quickSort($left, $random), [$pivot], quickSort($right, $random));
}

$sorted = range(1, 1000);
foreach (['first item' => false, 'random item' => true] as $name => $random) {
    $comparisons = 0;
    quickSort($sorted, $random);
    echo "pivot = $name: ", number_format($comparisons), " comparisons\n";
}
