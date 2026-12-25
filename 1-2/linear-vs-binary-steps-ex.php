<?php
function linearSteps(array $items, int $target): int
{
    $steps = 0;
    foreach ($items as $item) {
        $steps++;
        if ($item === $target) {
            break;
        }
    }
    return $steps;
}

function binarySteps(array $items, int $target): int
{
    $steps = 0;
    $low = 0;
    $high = count($items) - 1;
    while ($low <= $high) {
        $steps++;
        $mid = intdiv($low + $high, 2);
        if ($items[$mid] === $target) {
            break;
        }
        if ($items[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return $steps;
}

foreach ([1000, 1000000] as $n) {
    $items = range(1, $n);
    echo "n = $n: linear ", linearSteps($items, $n), ", binary ", binarySteps($items, $n), "\n";
}
