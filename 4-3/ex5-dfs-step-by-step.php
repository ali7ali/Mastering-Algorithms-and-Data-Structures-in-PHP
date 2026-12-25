<?php
$graph = [
    'A' => ['B', 'C'],
    'B' => ['A', 'D'],
    'C' => ['A', 'E'],
    'D' => ['B', 'F'],
    'E' => ['C', 'F'],
    'F' => ['D', 'E'],
];

function dfs(array $graph, string $node, array &$visited): void
{
    $visited[$node] = true;
    echo "visit $node\n";
    foreach ($graph[$node] as $next) {
        if (!isset($visited[$next])) {
            dfs($graph, $next, $visited);
        }
    }
}

$visited = [];
dfs($graph, 'A', $visited);
