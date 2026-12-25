<?php
require 'node.php';

function remove(?Node $node, int $value): ?Node
{
    if ($node === null) {
        return null;
    }
    if ($value < $node->value) {
        $node->left = remove($node->left, $value);
    } elseif ($value > $node->value) {
        $node->right = remove($node->right, $value);
    } elseif ($node->left === null || $node->right === null) {
        return $node->left ?? $node->right;
    } else {
        $next = min(inOrder($node->right));
        $node->value = $next;
        $node->right = remove($node->right, $next);
    }
    return $node;
}

$root = null;
foreach ([10, 5, 15, 3, 7, 12, 18] as $value) {
    $root = insert($root, $value);
}
$root = remove($root, 10);
echo "new root: $root->value\n", implode(' ', inOrder($root)), "\n";
