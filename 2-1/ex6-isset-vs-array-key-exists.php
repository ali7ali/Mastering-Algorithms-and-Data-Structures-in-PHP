<?php
// isset() returns false when the key exists but its value is null
$settings = ['theme' => 'dark', 'cache' => null];

var_dump(isset($settings['cache']));             // Output: bool(false)
var_dump(array_key_exists('cache', $settings));  // Output: bool(true)
