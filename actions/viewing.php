<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$disk = require __DIR__ . '/../init.php';

/** @var \Arhitector\Yandex\Disk\Resource\Closed $resource */

$resource = $disk->getResource($_POST['path']);

$file_name = $resource->name;

$file_path = __DIR__ . "/../uploads/{$file_name}";

try {
    $resource->download($file_path);
}
catch (\Arhitector\Yandex\Disk\Exception\AlreadyExistsException $exp) {
    // файл сущ, продолжаем
}

header("Location: /view.php?file=" . $file_name);
exit;