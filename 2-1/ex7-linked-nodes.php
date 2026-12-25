<?php
class Node
{
    public ?Node $next = null;

    public function __construct(public string $value) {}
}

$head = new Node('apple');
$head->next = new Node('banana');
$head->next->next = new Node('cherry');

for ($node = $head; $node !== null; $node = $node->next) {
    echo $node->value, " -> ";
}
echo "null\n";