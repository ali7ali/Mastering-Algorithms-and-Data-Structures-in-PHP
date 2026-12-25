<?php
require 'autoload.php';

use Algorithms\InsertionSort;
use Algorithms\MergeSort;

function check(string $name, array $got, array $expected): void
{
    echo $got === $expected ? '  ok    ' : '  FAIL  ', $name, "\n";
}

foreach ([new MergeSort(), new InsertionSort()] as $sorter) {
    echo $sorter::class, "\n";
    check('empty list', $sorter->sort([]), []);
    check('one item', $sorter->sort([7]), [7]);
    check('same number twice', $sorter->sort([3, 1, 3, 2]), [1, 2, 3, 3]);

    $random = array_map(fn() => random_int(1, 1000), range(1, 500));
    $expected = $random;
    sort($expected);
    check('500 random numbers', $sorter->sort($random), $expected);
}
