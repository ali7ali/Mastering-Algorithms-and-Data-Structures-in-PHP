<?php
require 'dijkstra.php';

$roads = [
    'A' => ['B' => 1, 'C' => 4],
    'B' => ['A' => 1, 'C' => 2, 'D' => 5],
    'C' => ['A' => 4, 'B' => 2, 'D' => 1],
    'D' => ['B' => 5, 'C' => 1],
];

[$distance, $cameFrom] = dijkstra($roads, 'A');
foreach ($distance as $city => $km) {
    echo "A to $city: $km km\n";
}

$path = [];
for ($city = 'D'; $city !== null; $city = $cameFrom[$city]) {
    array_unshift($path, $city);
}
echo implode(' -> ', $path), "\n";
