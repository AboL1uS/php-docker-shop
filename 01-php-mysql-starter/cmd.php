<?php
// Подключаем логику
require_once 'cmd_logic.php';

// Список команд, которые мы хотим выполнить на сервере
$commands = [
    'whoami' => 'Кто я? (текущий пользователь)',
    'id' => 'Идентификаторы пользователя',
    'ls -la' => 'Список файлов в текущей директории',
    'ps' => 'Запущенные процессы в контейнере',
    'uname -a' => 'Информация о ядре Linux'
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель сервера</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Стили для имитации хакерского черного терминала */
        .terminal {
            background-color: #1e1e1e;
            color: #00ff00;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', Courier, monospace;
            white-space: pre-wrap; /* Сохраняем переносы строк */
            margin-bottom: 30px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h2>Информационно-административная панель сервера</h2>
    <p>Ниже представлены результаты выполнения команд Linux внутри нашего Docker-контейнера:</p>
    
    <?php foreach ($commands as $cmd => $description): ?>
        <h3><?= $description ?> (команда: <code><?= $cmd ?></code>)</h3>
        <div class="terminal"><?= executeUnixCommand($cmd) ?></div>
    <?php endforeach; ?>

</body>
</html>