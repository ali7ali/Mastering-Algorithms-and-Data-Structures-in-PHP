<?php
function bubbleSort(array $a): array
{
    $n = count($a);
    for ($pass = 1; $pass < $n; $pass++) {
        $swapped = false;
        for ($i = 0; $i < $n - $pass; $i++) {
            if ($a[$i] > $a[$i + 1]) {
                [$a[$i], $a[$i + 1]] = [$a[$i + 1], $a[$i]];
                $swapped = true;
            }
        }
        if (!$swapped) {
            break;
        }
    }
    return $a;
}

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
