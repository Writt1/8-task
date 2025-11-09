<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$disk = require __DIR__ . '/../init.php';

/** @var \Arhitector\Yandex\Disk\Resource\Closed $resource */

$resource = $disk->getResource($_POST['path']);
$current_folder = $_POST['current_folder'];

$file_name = $resource->name;

$file_path = __DIR__ . "/../uploads/{$file_name}";

try {
    $resource->delete(true);
    unlink($file_path);
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&success=file-deleted");
    exit;
}
catch (\Arhitector\Yandex\Client\Exception\NotFoundException $exp) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=file-not-found");
    exit;
}
catch (Exception $e) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=other");
    exit;
}