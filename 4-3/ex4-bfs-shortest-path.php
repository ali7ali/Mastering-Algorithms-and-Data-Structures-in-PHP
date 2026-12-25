<?php
$graph = [
    'A' => ['B', 'C'],
    'B' => ['A', 'D'],
    'C' => ['A', 'E'],
    'D' => ['B', 'F'],
    'E' => ['C', 'F'],
    'F' => ['D', 'E'],
];

function shortestPath(array $graph, string $start, string $goal): array
{
    $cameFrom = [$start => null];
    $queue = new SplQueue();
    $queue->enqueue($start);
    while (!$queue->isEmpty()) {
        $node = $queue->dequeue();
        echo "visit $node\n";
        foreach ($graph[$node] as $next) {
            if (!array_key_exists($next, $cameFrom)) {
                $cameFrom[$next] = $node;
                $queue->enqueue($next);
            }
        }
    }
    $path = [];
    for ($node = $goal; $node !== null; $node = $cameFrom[$node]) {
        array_unshift($path, $node);
    }
    return $path;
}

echo implode(' -> ', shortestPath($graph, 'A', 'F')), "\n";
