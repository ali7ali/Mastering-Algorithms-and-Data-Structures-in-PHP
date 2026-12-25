<?php
function hasDuplicate(array $items): bool
{
    $n = count($items);
    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            if ($items[$i] === $items[$j]) {
                return true;
            }
        }
    }
    return false;
}

function hasDuplicateFast(array $items): bool
{
    $seen = [];
    foreach ($items as $item) {
        if (isset($seen[$item])) {
            return true;
        }
        $seen[$item] = true;
    }
    return false;
}

foreach ([1000, 10000] as $n) {
    $items = range(1, $n);
    foreach (['hasDuplicate', 'hasDuplicateFast'] as $check) {
        $start = hrtime(true);
        $check($items);
        printf("%-17s n = %5d: %8.2f ms\n", $check, $n, (hrtime(true) - $start) / 1e6);
    }
}
