<?php
function isBalanced(string $code): bool
{
    $pairs = [')' => '(', ']' => '[', '}' => '{'];
    $stack = [];
    foreach (str_split($code) as $char) {
        if (in_array($char, $pairs, true)) {
            $stack[] = $char;
        } elseif (isset($pairs[$char]) && array_pop($stack) !== $pairs[$char]) {
            return false;
        }
    }
    return $stack === [];
}

foreach (['($a[0] + 1)', '($a[0) + 1]'] as $code) {
    echo $code, isBalanced($code) ? '  ok' : '  not balanced', "\n";
}
