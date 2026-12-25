<?php
$needs = [
    'shop' => ['payment', 'mail'],
    'payment' => ['http'],
    'mail' => ['http'],
    'http' => [],
];

function install(string $package, array $needs, array &$done): void
{
    if (isset($done[$package])) {
        return;
    }
    foreach ($needs[$package] as $other) {
        install($other, $needs, $done);
    }
    $done[$package] = true;
    echo "install $package\n";
}

$done = [];
install('shop', $needs, $done);
