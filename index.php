<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$disk = require __DIR__ . '/init.php';
function formatMemory($size): string
{
    $units = [ 'Б', 'КБ', 'МБ', 'ГБ', 'ТБ', 'ПБ', 'ЕБ', 'ЗБ', 'ИБ' ];
    $base = log( $size, 1000 );
    return round(pow(1000, $base - floor($base)), 2) . ' ' . $units[ floor($base) ];
}

$current_folder = isset($_GET['folder']) ? $_GET['folder'] : 'disk:/';

$resource = $disk->getResource($current_folder);

$allResources = [];

foreach ($resource->items as $item) {
    $size = ($item['type'] === 'file') ? formatMemory($item['size']) : null;
    $media_type = ($item['type'] === 'file') ? $item['media_type'] : "папка";
    $date = new DateTime($item['created']);
    $created = $date->format('d.m.Y H:i');

    $allResources[] = [
        'name' => $item['name'],
        'type' => $item['type'],
        'path' => $item['path'],
        'created' => $created,
        'size' => $size,
        'media_type' => $media_type
    ];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD приложение</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header>
    <h1>CRUD приложение для работы с Яндекс Диском по API</h1>
</header>

<main>

    <nav class="breadcrumbs">
        <?php if ($current_folder !== 'disk:/') :?>
            <div class="back-button" onclick="window.location='/index.php?folder=disk:/'" style="cursor:pointer;">Назад</div>
        <?php endif; ?>
        <span>Текущая папка: <?php echo substr($current_folder, 5) ?></span>
    </nav>

    <section class="actions" style="display: flex; gap: 5px; align-items: center;">
        <?php if (isset($_GET['err'])): ?>
            <div style="padding:10px;background:#ffdddd;color:#a33;margin:10px 0;border:1px solid #a33;">
                <?php
                switch ($_GET['err']) {
                    case 'folder-name-empty':
                        echo "Ошибка: имя папки не может быть пустым";
                        break;
                    case 'folder-exists':
                        echo "Ошибка: папка с таким именем уже существует";
                        break;
                    case 'file-not-found':
                        echo "Файл для удаления не найден";
                        break;
                    case 'file-exist':
                        echo "Файл уже существует";
                        break;
                    default:
                        echo "Неизвестная ошибка.";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['success'])): ?>
            <div style="padding:10px;background:#ddffdd;color:#3a3;margin:10px 0;border:1px solid #3a3;">
                <?php
                switch ($_GET['success']) {
                    case 'folder-created':
                        echo "Папка создана ✅";
                        break;
                    case 'file-deleted':
                        echo "Удалено ✅";
                        break;
                    case 'file-uploaded':
                        echo "Файл загружен ✅";
                        break;
                }
                ?>
            </div>
        <?php endif; ?>
        <form action="/actions/create_folder.php" method="post">
            <input type="text" name="name" placeholder="Имя папки" required>
            <input type="hidden" name="current_folder" value="<?php echo $current_folder; ?>">
            <button type="submit">Создать папку</button>
        </form>
        <form action="/actions/upload.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="current_folder" value="<?php echo $current_folder; ?>">
            <input type="file" name="file" required>
            <button type="submit">Загрузить файл</button>
        </form>
    </section>

    <section class="file-list">
        <table>
            <thead>
            <tr>
                <th>Имя</th>
                <th>Тип</th>
                <th>Размер</th>
                <th>Дата Создания</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody id="files">
            <?php if (empty($allResources)) : ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:10px; color:#555;">
                        - Пусто -
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($allResources as $resource) { ?>
                    <tr>
                        <td>
                            <?php if ($resource['type'] === 'dir') { ?>
                                <a href="?folder=<?php echo urlencode($resource['path']); ?>" class="folder">
                                    <?php echo '📁 ' . $resource['name']; ?>
                                </a>
                            <?php } else { ?>
                                <?php echo $resource['name']; ?>
                            <?php } ?>
                        </td>
                        <td><?php echo $resource['media_type'] ?></td>
                        <td><?php echo $resource['size'] ?></td>
                        <td><?php echo $resource['created'] ?></td>
                        <td>
                            <div style="display: flex; gap: 5px; align-items: center;">
                                <?php if ($resource['type'] === 'file') { ?>
                                    <form action="/actions/viewing.php" method="post">
                                        <input type="hidden" name="path" value="<?php echo $resource['path'] ?>">
                                        <button type="submit">Просмотр</button>
                                    </form>
                                <?php } ?>
                                <form action="/actions/delete.php" method="post">
                                    <input type="hidden" name="path" value="<?php echo $resource['path'] ?>">
                                    <input type="hidden" name="current_folder" value="<?php echo $current_folder; ?>">
                                    <button type="submit" class="delete">Удалить</button>
                                </form>
                            </div>

                        </td>
                    </tr>
                <?php } ?>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>

<footer>
    <p>© CRUD приложение</p>
</footer>

<script></script>
</body>
</html>