<?php
// Сохранение настроек. Принимает только POST (форма с главной страницы).
require_once __DIR__ . '/../src/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    savePrefs($_POST);
}

// После POST всегда редирект (PRG), чтобы обновление страницы не отправляло форму повторно
header('Location: /index.php');
exit;
