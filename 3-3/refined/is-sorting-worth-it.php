<?php
require 'binary-search.php';

$numbers = range(1, 100000);
shuffle($numbers);

foreach ([1, 2000] as $searches) {
    $targets = array_slice($numbers, -$searches);

    $start = hrtime(true);
    foreach ($targets as $target) {
        in_array($target, $numbers, true);
    }
    $linear = (hrtime(true) - $start) / 1e6;

    $start = hrtime(true);
    $sorted = $numbers;
    sort($sorted);
    foreach ($targets as $target) {
        binarySearch($sorted, $target);
    }
    $binary = (hrtime(true) - $start) / 1e6;

    $start = hrtime(true);
    $keys = array_flip($numbers);
    foreach ($targets as $target) {
        isset($keys[$target]);
    }
    $lookup = (hrtime(true) - $start) / 1e6;

    printf("%d searches: linear %.2f ms, ", $searches, $linear);
    printf("sort + binary %.2f ms, keys %.2f ms\n", $binary, $lookup);
}
