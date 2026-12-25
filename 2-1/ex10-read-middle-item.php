<?php
$n = 100000;
$array = range(1, $n);
$list = new SplDoublyLinkedList();
foreach ($array as $value) {
    $list->push($value);
}

$start = hrtime(true);
for ($i = 0; $i < 1000; $i++) {
    $value = $array[50000];
}
$arrayMs = (hrtime(true) - $start) / 1e6;

$start = hrtime(true);
for ($i = 0; $i < 1000; $i++) {
    $value = $list[50000];
}
$listMs = (hrtime(true) - $start) / 1e6;

printf("array: %8.3f ms\n", $arrayMs);
printf("list:  %8.3f ms\n", $listMs);