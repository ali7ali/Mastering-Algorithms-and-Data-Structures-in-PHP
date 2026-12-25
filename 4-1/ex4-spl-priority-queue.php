<?php
$tickets = new SplPriorityQueue();
$tickets->insert('change a color', 1);
$tickets->insert('website is down', 10);
$tickets->insert('login problem', 5);

while (!$tickets->isEmpty()) {
    echo 'next: ', $tickets->extract(), "\n";
}
