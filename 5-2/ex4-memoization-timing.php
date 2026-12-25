<?php
function slow(int $n): int
{
    return $n < 2 ? $n : slow($n - 1) + slow($n - 2);
}

function fast(int $n, array &$memo): int
{
    if ($n < 2) {
        return $n;
    }
    if (!isset($memo[$n])) {
        $memo[$n] = fast($n - 1, $memo) + fast($n - 2, $memo);
    }
    return $memo[$n];
}

$start = hrtime(true);
echo 'slow: ', slow(35), ' in ', round((hrtime(true) - $start) / 1e6, 2), " ms\n";

$memo = [];
$start = hrtime(true);
echo 'fast: ', fast(35, $memo), ' in ', round((hrtime(true) - $start) / 1e6, 2), " ms\n";
