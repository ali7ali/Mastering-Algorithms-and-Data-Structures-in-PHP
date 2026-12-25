<?php
require 'node.php';

$root = null;
foreach ([10, 5, 15, 3, 7, 12, 18] as $value) {
    $root = insert($root, $value);
}
echo implode(' ', inOrder($root)), "\n";

function contains(?Node $node, int $target): bool
{
    while ($node !== null) {
        echo "look at $node->value\n";
        if ($node->value === $target) {
            return true;
        }
        $node = $target < $node->value ? $node->left : $node->right;
    }
    return false;
}

echo contains($root, 7) ? "found\n" : "not found\n";
