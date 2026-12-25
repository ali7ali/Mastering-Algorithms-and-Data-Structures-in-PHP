<?php
function measure(string $name, callable $work): void
{
    $start = hrtime(true);
    $result = $work();
    $ms = (hrtime(true) - $start) / 1e6;
    echo str_pad($name, 14), count($result), ' items, ', number_format($ms, 2), " ms\n";
}

$emails = [];
for ($i = 0; $i < 20000; $i++) {
    $emails[] = 'user' . random_int(1, 15000) . '@example.com';
}

measure('in_array', function () use ($emails) {
    $unique = [];
    foreach ($emails as $email) {
        if (!in_array($email, $unique, true)) {
            $unique[] = $email;
        }
    }
    return $unique;
});

measure('keys', function () use ($emails) {
    $unique = [];
    foreach ($emails as $email) {
        $unique[$email] = true;
    }
    return array_keys($unique);
});

measure('array_unique', fn() => array_unique($emails));
