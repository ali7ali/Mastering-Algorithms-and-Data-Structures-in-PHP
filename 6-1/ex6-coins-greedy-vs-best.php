<?php
function greedy(array $coins, int $amount): int
{
    rsort($coins);
    $count = 0;
    foreach ($coins as $coin) {
        $count += intdiv($amount, $coin);
        $amount %= $coin;
    }
    return $count;
}

function best(array $coins, int $amount): int
{
    $need = [0];
    for ($sum = 1; $sum <= $amount; $sum++) {
        $need[$sum] = INF;
        foreach ($coins as $coin) {
            if ($coin <= $sum) {
                $need[$sum] = min($need[$sum], $need[$sum - $coin] + 1);
            }
        }
    }
    return $need[$amount];
}

foreach ([[1, 2, 5], [1, 3, 4]] as $coins) {
    echo implode(', ', $coins), ': greedy ', greedy($coins, 6), ', best ', best($coins, 6), "\n";
}
