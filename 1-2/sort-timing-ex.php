<?php
foreach ([10000, 100000, 1000000] as $n) {
    $items = range(1, $n);
    shuffle($items);
    $start = hrtime(true);
    sort($items);
    printf("sort n = %7d: %7.1f ms\n", $n, (hrtime(true) - $start) / 1e6);
}
