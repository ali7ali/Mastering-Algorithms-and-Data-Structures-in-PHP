<?php
class MinHeap
{
    private array $heap = [];

    public function insert(int $value): void
    {
        $this->heap[] = $value;
        $i = count($this->heap) - 1;
        while ($i > 0 && $this->heap[$i] < $this->heap[$parent = intdiv($i - 1, 2)]) {
            $this->swap($i, $parent);
            $i = $parent;
        }
    }

    public function extract(): ?int
    {
        if (count($this->heap) < 2) {
            return array_pop($this->heap);
        }
        $smallest = $this->heap[0];
        $this->heap[0] = array_pop($this->heap);
        $this->moveDown(0);
        return $smallest;
    }

    private function moveDown(int $i): void
    {
        $child = 2 * $i + 1;
        if ($child + 1 < count($this->heap) && $this->heap[$child + 1] < $this->heap[$child]) {
            $child++;
        }
        if ($child < count($this->heap) && $this->heap[$child] < $this->heap[$i]) {
            $this->swap($i, $child);
            $this->moveDown($child);
        }
    }

    private function swap(int $a, int $b): void
    {
        [$this->heap[$a], $this->heap[$b]] = [$this->heap[$b], $this->heap[$a]];
    }
}

$heap = new MinHeap();
foreach ([10, 5, 20, 3, 8] as $value) {
    $heap->insert($value);
}
while (($value = $heap->extract()) !== null) {
    echo $value, ' ';
}
echo "\n";
