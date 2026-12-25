<?php
function binarySearch(array $sorted, int $target): ?int
{
    $low = 0;
    $high = count($sorted) - 1;
    while ($low <= $high) {
        $middle = intdiv($low + $high, 2);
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
