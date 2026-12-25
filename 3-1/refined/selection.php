<?php
function selectionSort(array $a): array
{
    $n = count($a);
    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($a[$j] < $a[$min]) {
                $min = $j;
            }
        }
        [$a[$i], $a[$min]] = [$a[$min], $a[$i]];
    }
    return $a;
}

echo implode(' ', selectionSort([64, 25, 12, 22, 11])), "\n";
