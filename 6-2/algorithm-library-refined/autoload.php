<?php
spl_autoload_register(function (string $class): void {
    $name = str_replace('Algorithms\\', '', $class);
    $file = __DIR__ . "/src/$name.php";
    if (is_file($file)) {
        require $file;
    }
});
