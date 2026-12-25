<?php
function dijkstra(array $graph, string $start): array
{
    $distance = array_fill_keys(array_keys($graph), INF);
    $distance[$start] = 0;
    $cameFrom = [$start => null];
    $queue = new SplPriorityQueue();
    $queue->insert($start, 0);
    $done = [];

    while (!$queue->isEmpty()) {
        $node = $queue->extract();
        if (isset($done[$node])) {
            continue;
        }
        $done[$node] = true;

        foreach ($graph[$node] as $next => $km) {
            $new = $distance[$node] + $km;
            if ($new < $distance[$next]) {
                $distance[$next] = $new;
                $cameFrom[$next] = $node;
                $queue->insert($next, -$new);
            }
        }
    }
    return [$distance, $cameFrom];
}
