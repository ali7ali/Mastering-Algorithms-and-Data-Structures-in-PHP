<?php
class Node
{
    public ?Node $next = null;

    public function __construct(public mixed $value) {}
}

class LinkedList
{
    private ?Node $head = null;
    private ?Node $tail = null;

    public function addLast(mixed $value): void
    {
        $node = new Node($value);
        if ($this->head === null) {
            $this->head = $node;         // first item
        } else {
            $this->tail->next = $node;   // link after the last one
        }
        $this->tail = $node;
    }

    public function removeFirst(): mixed
    {
        if ($this->head === null) {
            return null;                 // empty list
        }
        $value = $this->head->value;
        $this->head = $this->head->next;
        if ($this->head === null) {
            $this->tail = null;
        }
        return $value;
    }
}

$list = new LinkedList();
$list->addLast('apple');
$list->addLast('banana');
$list->addLast('cherry');

echo $list->removeFirst(), "\n";
echo $list->removeFirst(), "\n";
echo $list->removeFirst(), "\n";
var_dump($list->removeFirst());