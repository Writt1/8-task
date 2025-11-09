<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$disk = require __DIR__ . '/../init.php';

$current_folder = $_POST['current_folder'];
$file = $_FILES['file'];

$path = '';

if ($current_folder === 'disk:/') {
    $path = $current_folder . $file['name'];
} else {
    $path = $current_folder . '/' . $file['name'];
}

try {
    $resource = $disk->getResource($path);
    $resource->upload($file['tmp_name']);
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&success=file-uploaded");
    exit;
}
catch (\Arhitector\Yandex\Disk\Exception\AlreadyExistsException $exp) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=file-exist");
    exit;
}
catch (Exception $e) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=other");
    exit;
}