<?php

declare(strict_types=1);

$autoloader = __DIR__ . '/../vendor/autoload.php';
if (!is_file($autoloader)) {
    fwrite(STDERR, "Run composer install first.\n");
    exit(1);
}
require $autoloader;
