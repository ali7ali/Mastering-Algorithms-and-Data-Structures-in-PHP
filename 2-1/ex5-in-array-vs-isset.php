<?php
// Searching values with in_array() is O(n); looking up a key with isset() is O(1) on average
$ids = range(1, 100000);   // 100,000 user IDs
$searches = 1000;

$start = hrtime(true);
for ($i = 0; $i < $searches; $i++) {
    in_array(-1, $ids);    // -1 is not in the list
}
$scanMs = (hrtime(true) - $start) / 1e6;

$start = hrtime(true);
$map = array_flip($ids);   // values become keys
$flipMs = (hrtime(true) - $start) / 1e6;

$start = hrtime(true);
for ($i = 0; $i < $searches; $i++) {
    isset($map[-1]);
}
$keyMs = (hrtime(true) - $start) / 1e6;

printf("in_array:   %8.3f ms\n", $scanMs);
printf("array_flip: %8.3f ms\n", $flipMs);
printf("isset:      %8.3f ms\n", $keyMs);
// Example output (times change from run to run):
// in_array:    180.750 ms
// array_flip:    1.081 ms
// isset:         0.016 ms
