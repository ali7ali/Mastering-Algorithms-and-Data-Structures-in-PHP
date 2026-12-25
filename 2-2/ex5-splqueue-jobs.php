<?php
$jobs = new SplQueue();
$jobs->enqueue('send email');
$jobs->enqueue('resize image');
$jobs->enqueue('make invoice');

while (!$jobs->isEmpty()) {
    echo 'working on: ', $jobs->dequeue(), ', still waiting: ', count($jobs), "\n";
}
