<?php
$sales = ['book' => 120, 'lamp' => 45, 'phone' => 310, 'chair' => 80, 'watch' => 260];

$heap = new SplMinHeap();
foreach ($sales as $product => $sold) {
    $heap->insert([$sold, $product]);
    if (count($heap) > 3) {
        $heap->extract();
    }
}

foreach ($heap as [$sold, $product]) {
    echo "$product: $sold\n";
}
