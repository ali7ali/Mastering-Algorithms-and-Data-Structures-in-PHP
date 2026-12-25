<?php
require 'sorts.php';

$lists = [];
foreach ([1000, 2000, 4000] as $n) {
    $lists[$n] = range(1, $n);
    shuffle($lists[$n]);
}

foreach (['bubbleSort', 'insertionSort', 'selectionSort', 'sort'] as $name) {
    $times = [];
    foreach ($lists as $copy) {
        $start = hrtime(true);
        $name === 'sort' ? sort($copy) : $name($copy);
        $times[] = round((hrtime(true) - $start) / 1e6, 2) . ' ms';
    }
    echo "$name: ", implode(', ', $times), "\n";
}
