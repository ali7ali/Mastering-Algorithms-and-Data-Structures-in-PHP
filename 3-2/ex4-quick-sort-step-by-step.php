<?php
function quickSort(array $items): array
{
    if (count($items) <= 1) {
        return $items;
    }
    $pivot = array_shift($items);
    $left = $right = [];
    foreach ($items as $item) {
        if ($item < $pivot) {
            $left[] = $item;
        } else {
            $right[] = $item;
        }
    }
    return array_merge(quickSort($left), [$pivot], quickSort($right));
}

echo implode(' ', quickSort([38, 27, 43, 3, 9, 82, 10, 15])), "\n";
