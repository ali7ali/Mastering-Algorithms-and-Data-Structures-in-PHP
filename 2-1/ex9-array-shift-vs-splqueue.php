<?php
$n = 20000;   // jobs in the queue

$jobs = range(1, $n);
$start = hrtime(true);
while ($jobs) {
    array_shift($jobs);   // take the first job
}
$arrayMs = (hrtime(true) - $start) / 1e6;

$queue = new SplQueue();
foreach (range(1, $n) as $job) {
    $queue->enqueue($job);
}
$start = hrtime(true);
while (!$queue->isEmpty()) {
    $queue->dequeue();    // take the first job
}
$queueMs = (hrtime(true) - $start) / 1e6;

printf("array_shift: %8.1f ms\n", $arrayMs);
printf("SplQueue:    %8.1f ms\n", $queueMs);