<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$disk = require __DIR__ . '/../init.php';

if (empty($_POST['name'])) {
    header("Location: /index.php?folder=" . urlencode($_POST['current_folder']) . "&err=folder-name-empty");
    exit;
}

$current_folder = $_POST['current_folder'];
$folder_name = trim($_POST['name']);

$path = rtrim($current_folder, '/') . '/' . $folder_name;

try {
    $resource = $disk->getResource($path);
    $resource->create();
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&success=folder-created");
    exit;
}
catch (\Arhitector\Yandex\Disk\Exception\AlreadyExistsException $exp) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=folder-exists");
    exit;
}
catch (Exception $e) {
    header("Location: /index.php?folder=" . urlencode($current_folder) . "&err=other");
    exit;
}