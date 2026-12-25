<?php
$roads = [
    'A' => ['B' => 1, 'C' => 4],
    'B' => ['C' => 2, 'D' => 5],
    'C' => ['D' => 1],
    'D' => [],
];

foreach ($roads as $from => $targets) {
    foreach ($targets as $to => $km) {
        echo "$from -> $to: $km km\n";
    }
}
echo 'D to A: ', isset($roads['D']['A']) ? 'yes' : 'no road', "\n";
