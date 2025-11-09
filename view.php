<?php

$file_name = $_GET['file'];
$file_path = __DIR__ . "/uploads/$file_name";
$extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $file_name ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>CRUD приложение для работы с Яндекс Диском по API</h1>
</header>

<main>
    <div class='viewer'>
        <?php
        switch ($extension) {

            case 'txt':
            case 'log':
            case 'md':
                $content = htmlspecialchars(file_get_contents($file_path));
            echo "<pre style='white-space: pre-wrap; word-wrap: break-word;'>{$content}</pre>";
            break;
                break;

            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'webp':
                echo "<img src=\"/uploads/{$file_name}\" style=\"max-width:600px;\">";
                break;

            case 'mp4':
            case 'webm':
            case 'ogg':
                echo "
            <video width='600' controls>
                <source src='/uploads/{$file_name}'>
            </video>
        ";
                break;

            case 'mp3':
            case 'wav':
                echo "
            <audio controls>
                <source src='/uploads/{$file_name}'>
            </audio>
        ";
                break;

            case 'pdf':
                echo "
            <iframe src='/uploads/{$file_name}' width='600' height='800'>
            </iframe>
        ";
                break;

            default:
                echo "Этот тип файлов нельзя отобразить.";
        }
        echo "</div>";
        ?>
    </div>
    <nav class="breadcrumbs">
        <div class="back-button-view" onclick="window.location='/index.php?folder=disk:/'" style="cursor:pointer;">Назад</div>>
    </nav>
</main>

<footer>
    <p>© CRUD приложение</p>
</footer>

<script></script>
</body>
</html>