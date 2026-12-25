<?php
function factorial(int $n): int
{
    if ($n <= 1) {
        return 1;                    // base case
    }
    return $n * factorial($n - 1);   // recursive step
}

echo factorial(5), "\n";
