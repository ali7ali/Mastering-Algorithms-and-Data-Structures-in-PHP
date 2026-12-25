<?php
$prices = ['tea' => 3, 'cake' => 5, 'milk' => 2];

$copy = $prices;
sort($copy);
echo 'sort:  ', json_encode($copy), "\n";

$copy = $prices;
asort($copy);
echo 'asort: ', json_encode($copy), "\n";

$copy = $prices;
ksort($copy);
echo 'ksort: ', json_encode($copy), "\n";

$users = [['name' => 'Sara', 'age' => 31], ['name' => 'Omar', 'age' => 24]];
usort($users, fn($a, $b) => $a['age'] <=> $b['age']);
echo 'usort: ', implode(', ', array_column($users, 'name')), "\n";
