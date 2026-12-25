<?php
namespace Algorithms;

final class MergeSort implements Sorter
{
    public function sort(array $items): array
    {
        if (count($items) < 2) {
            return $items;
        }
        $middle = intdiv(count($items), 2);
        $left = $this->sort(array_slice($items, 0, $middle));
        $right = $this->sort(array_slice($items, $middle));

        $result = [];
        $i = $j = 0;
        while ($i < count($left) && $j < count($right)) {
            $result[] = $left[$i] <= $right[$j] ? $left[$i++] : $right[$j++];
        }
        return [...$result, ...array_slice($left, $i), ...array_slice($right, $j)];
    }
}
