<?php
function merge(array $left, array $right): array
{
    $result = [];
    $i = $j = 0;
    while ($i < count($left) && $j < count($right)) {
        $result[] = $left[$i] <= $right[$j] ? $left[$i++] : $right[$j++];
    }
    return array_merge($result, array_slice($left, $i), array_slice($right, $j));
}

function mergeSort(array $items): array
{
    if (count($items) <= 1) {
        return $items;
    }
    $middle = intdiv(count($items), 2);
    $left = mergeSort(array_slice($items, 0, $middle));
    $right = mergeSort(array_slice($items, $middle));
    return merge($left, $right);
}

echo implode(' ', mergeSort([38, 27, 43, 3, 9, 82, 10, 15])), "\n";
