<?php
function sumTo(int $n): int
{
    return $n === 0 ? 0 : $n + sumTo($n - 1);
}

function sumLoop(int $n): int
{
    $sum = 0;
    for ($i = 1; $i <= $n; $i++) {
        $sum += $i;
    }
    return $sum;
}

$before = memory_get_peak_usage();
echo "loop:      ", sumLoop(50000), "\n";
printf("extra memory: %.1f MB\n", (memory_get_peak_usage() - $before) / 1e6);
echo "recursion: ", sumTo(50000), "\n";
printf("extra memory: %.1f MB\n", (memory_get_peak_usage() - $before) / 1e6);
