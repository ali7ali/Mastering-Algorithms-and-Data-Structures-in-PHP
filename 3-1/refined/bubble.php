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

echo implode(' ', bubbleSort([64, 25, 12, 22, 11])), "\n";
