<?php
$calls = 0;

function fib(int $n): int
{
    global $calls;
    $calls++;
    return $n < 2 ? $n : fib($n - 1) + fib($n - 2);
}

foreach ([10, 20, 30] as $n) {
    $calls = 0;
    echo "fib($n) = ", fib($n), ", calls: ", number_format($calls), "\n";
}
