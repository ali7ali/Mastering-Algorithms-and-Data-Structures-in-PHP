<?php
$fruits = ['Apple', 'Banana', 'Cherry'];

$position = array_search('Apple', $fruits, true);
var_dump($position);

if ($position) {
    echo "first check: found\n";
}
if ($position !== false) {
    echo "second check: found\n";
}
