<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$token = $_ENV['YANDEX_TOKEN'] ?? getenv('YANDEX_TOKEN') ?? '';

if (!$token) {
    die('YANDEX_TOKEN не задан!');
}

return new Arhitector\Yandex\Disk($_ENV['YANDEX_TOKEN']);
