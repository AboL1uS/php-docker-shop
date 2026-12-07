<?php
// Общий старт для всех страниц сайта: подключения, БД, сессия.

// Предупреждения PHP не показываем пользователю — они попадают в лог контейнера
ini_set('display_errors', '0');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/DbSessionHandler.php';
require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/prefs_logic.php';
require_once __DIR__ . '/auth_logic.php';
require_once __DIR__ . '/files_logic.php';
require_once __DIR__ . '/layout.php';

// Папка с загруженными PDF — вне корня сайта, поэтому по прямой ссылке файлы не открыть
const UPLOAD_DIR = '/var/www/uploads';

// Экранирование текста перед выводом в HTML (защита от XSS)
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$db = getDb();

// Сессии хранятся в MySQL (таблица sessions).
// Безопасные параметры cookie сессии (httponly, samesite, strict_mode) заданы в php.ini, здесь их не дублируем.
session_set_save_handler(new DbSessionHandler($db), true);
session_start();

// Счётчик посещений в рамках текущей сессии
$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;
