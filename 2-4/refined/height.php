<?php
require 'node.php';

function height(?Node $node): int
{
    return $node === null ? 0 : 1 + max(height($node->left), height($node->right));
}

$sorted = range(1, 1000);
$mixed = $sorted;
shuffle($mixed);

foreach (['mixed order' => $mixed, 'sorted order' => $sorted] as $name => $values) {
    $root = null;
    foreach ($values as $value) {
        $root = insert($root, $value);
    }
    echo "$name: ", height($root), " levels\n";
}
