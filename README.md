## Запуск

### 1. Установить библиотеки для работы с яндекс диском по API и для работы с .env

```
$ composer require arhitector/yandex dev-master
$ composer require vlucas/phpdotenv
```

### 2. Задать в файле .env переменную YANDEX_TOKEN

### 3. Создать папку /uploads/ для скачивания, чтобы можно было просматривать файлы

## Функционал

### Изначально текущая папка - disk:/

<img width="1917" height="961" alt="Screenshot from 2025-11-10 02-00-19" src="https://github.com/user-attachments/assets/7874c924-1a85-4d1f-91c0-184ab6963ade" />


### Папка actions

1. create_folder.php - создает папку
2. delete.php - удаляет папку или файл
3. upload.php - загружает файлы на яндекс диск
4. viewing.php - показывает/проигрывает содержание файлов на странице view.php
<img width="1917" height="961" alt="Screenshot from 2025-11-10 01-47-29" src="https://github.com/user-attachments/assets/f32e27e8-33ef-435c-845f-57fae98b6840" />
<img width="1917" height="961" alt="Screenshot from 2025-11-10 01-48-07" src="https://github.com/user-attachments/assets/5e75b37b-e0e6-4fe4-8cc7-1eee65f8fc4d" />
<img width="1917" height="961" alt="Screenshot from 2025-11-10 01-56-13" src="https://github.com/user-attachments/assets/51f3b5c9-6721-499f-9b77-67c56038ea95" />

