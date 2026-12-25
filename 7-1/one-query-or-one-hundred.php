<?php
$customers = [1 => 'Sara', 2 => 'Omar', 3 => 'Lina'];
$orders = [];
for ($i = 1; $i <= 100; $i++) {
    $orders[] = ['id' => $i, 'customer_id' => $i % 3 + 1];
}

$queries = 0;
$findCustomers = function (array $ids) use ($customers, &$queries): array {
    $queries++;
    return array_intersect_key($customers, array_flip($ids));
};

foreach ($orders as $order) {
    $name = $findCustomers([$order['customer_id']])[$order['customer_id']];
}
echo "one query per order: $queries queries\n";

$queries = 0;
$ids = array_unique(array_column($orders, 'customer_id'));
$byId = $findCustomers($ids);
foreach ($orders as $order) {
    $name = $byId[$order['customer_id']];
}
echo "all customers at once: $queries query\n";
