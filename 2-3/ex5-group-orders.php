<?php
$orders = [
    ['customer' => 'Sara', 'total' => 40],
    ['customer' => 'Omar', 'total' => 25],
    ['customer' => 'Sara', 'total' => 10],
];

$byCustomer = [];
foreach ($orders as $order) {
    $byCustomer[$order['customer']][] = $order['total'];
}

foreach ($byCustomer as $name => $totals) {
    echo "$name: total ", array_sum($totals), ', orders: ', count($totals), "\n";
}
