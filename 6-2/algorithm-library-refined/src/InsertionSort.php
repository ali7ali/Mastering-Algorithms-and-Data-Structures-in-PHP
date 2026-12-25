<?php
namespace Algorithms;

final class InsertionSort implements Sorter
{
    public function sort(array $items): array
    {
        for ($i = 1; $i < count($items); $i++) {
            $card = $items[$i];
            $j = $i - 1;
            while ($j >= 0 && $items[$j] > $card) {
                $items[$j + 1] = $items[$j];
                $j--;
            }
            $items[$j + 1] = $card;
        }
        return $items;
    }
}
