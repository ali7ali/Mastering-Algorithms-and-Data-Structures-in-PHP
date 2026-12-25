<?php
$places = ['A' => 0, 'B' => 1, 'C' => -2, 'D' => 5, 'E' => -10];

function nearestFirst(array $places, string $start): array
{
    $route = [$start];
    $here = $places[$start];
    unset($places[$start]);
    $total = 0;
    while ($places !== []) {
        uasort($places, fn($a, $b) => abs($a - $here) <=> abs($b - $here));
        $next = array_key_first($places);
        $total += abs($places[$next] - $here);
        $here = $places[$next];
        $route[] = $next;
        unset($places[$next]);
    }
    return [$route, $total];
}

[$route, $total] = nearestFirst($places, 'A');
echo implode(' -> ', $route), ": $total km\n";
