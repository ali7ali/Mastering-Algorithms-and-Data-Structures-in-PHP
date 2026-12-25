<?php
function fibonacci(int $n): int
{
    [$previous, $current] = [0, 1];
    for ($i = 1; $i <= $n; $i++) {
        [$previous, $current] = [$current, $previous + $current];
    }
    return $previous;
}

echo fibonacci(10), "\n";
echo fibonacci(35), "\n";
echo fibonacci(90), "\n";
