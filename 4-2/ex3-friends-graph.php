<?php
class Graph
{
    private array $neighbors = [];

    public function connect(string $a, string $b): void
    {
        $this->neighbors[$a][$b] = true;
        $this->neighbors[$b][$a] = true;
    }

    public function areConnected(string $a, string $b): bool
    {
        return isset($this->neighbors[$a][$b]);
    }

    public function neighborsOf(string $a): array
    {
        return array_keys($this->neighbors[$a] ?? []);
    }
}

$friends = new Graph();
$friends->connect('Ali', 'Sara');
$friends->connect('Ali', 'Omar');
$friends->connect('Sara', 'Lina');

echo 'friends of Ali: ', implode(', ', $friends->neighborsOf('Ali')), "\n";
echo 'Omar and Lina: ', $friends->areConnected('Omar', 'Lina') ? 'yes' : 'no', "\n";
