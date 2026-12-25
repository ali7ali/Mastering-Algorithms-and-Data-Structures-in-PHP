<?php
function insertionSort(array $a): array
{
    for ($i = 1; $i < count($a); $i++) {
        $card = $a[$i];
        $j = $i - 1;
        while ($j >= 0 && $a[$j] > $card) {
            $a[$j + 1] = $a[$j];
            $j--;
        }
        $a[$j + 1] = $card;
    }
    return $a;
}

echo implode(' ', insertionSort([64, 25, 12, 22, 11])), "\n";
