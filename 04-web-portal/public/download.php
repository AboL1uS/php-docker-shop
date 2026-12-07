<?php
// Отдача PDF владельцу. Файлы лежат вне корня сайта, поэтому только через этот скрипт с проверкой доступа.
require_once __DIR__ . '/../src/app.php';

requireLogin();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
// findFile ищет только среди файлов текущего пользователя
$file = $id === false ? null : findFile($db, $id, currentUserId());
$path = $file === null ? '' : UPLOAD_DIR . '/' . $file['stored_name'];

if ($file === null || !is_file($path)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Файл не найден';
    exit;
}

// inline — открыть в браузере, attachment — скачать
$mode = ($_GET['mode'] ?? '') === 'inline' ? 'inline' : 'attachment';

// Закрываем сессию до отдачи файла: иначе блокировка/соединение держится всё время передачи
// и другие запросы этого пользователя ждали бы окончания скачивания
session_write_close();

header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($path));
// filename — безопасное запасное имя для старых браузеров, filename*= — настоящее имя в UTF-8 (кириллица)
header('Content-Disposition: ' . $mode . '; filename="download.pdf"; filename*=UTF-8\'\'' . rawurlencode($file['original_name']));
// nosniff запрещает браузеру «угадывать» тип файла по содержимому
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
