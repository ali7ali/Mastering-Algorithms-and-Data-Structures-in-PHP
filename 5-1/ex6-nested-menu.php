<?php
$menu = [
    'Home' => [],
    'Courses' => [
        'PHP' => ['Arrays' => [], 'Recursion' => []],
        'WordPress' => [],
    ],
    'Contact' => [],
];

function printMenu(array $items, int $level = 0): void
{
    foreach ($items as $name => $children) {
        echo str_repeat('    ', $level), $name, "\n";
        printMenu($children, $level + 1);
    }
}

printMenu($menu);
