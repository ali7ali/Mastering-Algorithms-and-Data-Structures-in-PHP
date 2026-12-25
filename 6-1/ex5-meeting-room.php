<?php
$meetings = [
    ['name' => 'Budget', 'from' => 9, 'to' => 12],
    ['name' => 'Design', 'from' => 9, 'to' => 10],
    ['name' => 'Team', 'from' => 10, 'to' => 11],
    ['name' => 'Hiring', 'from' => 11, 'to' => 14],
    ['name' => 'Support', 'from' => 12, 'to' => 13],
];

usort($meetings, fn($a, $b) => $a['to'] <=> $b['to']);

$free = 0;
foreach ($meetings as $meeting) {
    if ($meeting['from'] >= $free) {
        echo "$meeting[name]: $meeting[from] to $meeting[to]\n";
        $free = $meeting['to'];
    }
}
