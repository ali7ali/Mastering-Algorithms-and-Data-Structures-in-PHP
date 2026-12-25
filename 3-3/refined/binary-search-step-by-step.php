<?php
function binarySearch(array $sorted, int $target): ?int
{
    $low = 0;
    $high = count($sorted) - 1;
    while ($low <= $high) {
        $middle = intdiv($low + $high, 2);
        echo "look at position $middle: $sorted[$middle]\n";
        if ($sorted[$middle] === $target) {
            return $middle;
        }
        if ($sorted[$middle] < $target) {
            $low = $middle + 1;
        } else {
            $high = $middle - 1;
        }
    }
    return null;
}

$numbers = [3, 9, 15, 27, 38, 43, 82, 90, 99];
var_dump(binarySearch($numbers, 43));
var_dump(binarySearch($numbers, 10));
