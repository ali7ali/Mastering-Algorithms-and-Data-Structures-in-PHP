<?php
$names = ['Ali', 'Sara', 'Omar', 'Lina'];
$matrix = array_fill(0, 4, array_fill(0, 4, 0));

foreach ([[0, 1], [0, 2], [1, 3]] as [$a, $b]) {
    $matrix[$a][$b] = 1;
    $matrix[$b][$a] = 1;
}

foreach ($matrix as $i => $row) {
    echo str_pad($names[$i], 6), implode(' ', $row), "\n";
}
