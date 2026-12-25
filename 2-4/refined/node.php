<?php
class Node
{
    public ?Node $left = null;
    public ?Node $right = null;

    public function __construct(public int $value) {}
}

function insert(?Node $node, int $value): Node
{
    if ($node === null) {
        return new Node($value);
    }
    if ($value < $node->value) {
        $node->left = insert($node->left, $value);
    } elseif ($value > $node->value) {
        $node->right = insert($node->right, $value);
    }
    return $node;
}

function inOrder(?Node $node): array
{
    if ($node === null) {
        return [];
    }
    return [...inOrder($node->left), $node->value, ...inOrder($node->right)];
}
