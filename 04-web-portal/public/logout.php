<?php
// Выход. Только POST, чтобы чужая страница не могла разлогинить пользователя обычной ссылкой.
require_once __DIR__ . '/../src/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    logout();
}

header('Location: /index.php');
exit;
