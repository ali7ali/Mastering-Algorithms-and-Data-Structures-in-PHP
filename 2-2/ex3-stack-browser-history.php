<?php
class Stack
{
    private array $items = [];

    public function push(mixed $item): void
    {
        $this->items[] = $item;
    }

    public function pop(): mixed
    {
        if ($this->items === []) {
            throw new UnderflowException('The stack is empty');
        }
        return array_pop($this->items);
    }
}

$pages = new Stack();
$pages->push('home');
$pages->push('shop');
$pages->push('cart');
echo 'back from: ', $pages->pop(), "\n";
echo 'back from: ', $pages->pop(), "\n";
