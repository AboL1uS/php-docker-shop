<?php
// Работа с PDF-файлами пользователя. Сами файлы лежат в UPLOAD_DIR на диске,
// а в таблице files хранится только запись о них (кто владелец, как называется, какого размера).

const MAX_PDF_SIZE = 10 * 1024 * 1024; // 10 МБ

// Загрузить PDF. Возвращает текст ошибки или null, если всё прошло успешно
function uploadPdf(mysqli $db, int $userId, array $file): ?string
{
    // 1. Проверка кода ошибки загрузки
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        $code = isset($file['error']) ? $file['error'] : UPLOAD_ERR_NO_FILE;
        if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
            return t('err_too_big');
        }
        if ($code === UPLOAD_ERR_NO_FILE) {
            return t('err_no_file');
        }
        return t('err_upload');
    }

    $tmp = (string)$file['tmp_name'];

    // 2. Файл должен быть именно загруженным через HTTP, а не подставленным путём
    if (!is_uploaded_file($tmp)) {
        return t('err_upload');
    }

    // 3. Размер: не пустой и не больше лимита
    $size = (int)$file['size'];
    if ($size <= 0 || $size > MAX_PDF_SIZE) {
        return t('err_too_big');
    }

    // 4. Тип определяем по содержимому, а не по расширению и не по заголовку от браузера (их можно подделать)
    if ((new finfo(FILEINFO_MIME_TYPE))->file($tmp) !== 'application/pdf') {
        return t('err_not_pdf');
    }

    // 5. Любой настоящий PDF начинается с сигнатуры «%PDF-»
    if (file_get_contents($tmp, false, null, 0, 5) !== '%PDF-') {
        return t('err_not_pdf');
    }

    // Имя на диске — случайное: исходное имя пользователя не попадает в путь (защита от ../ и коллизий)
    $storedName = bin2hex(random_bytes(16)) . '.pdf';
    // Исходное имя оставляем только для показа: убираем путь и обрезаем до размера поля в БД
    $originalName = mb_substr(basename((string)$file['name']), 0, 255);

    if (!move_uploaded_file($tmp, UPLOAD_DIR . '/' . $storedName)) {
        return t('err_upload');
    }

    try {
        $stmt = $db->prepare(
            'INSERT INTO files (user_id, original_name, stored_name, size) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $originalName, $storedName, $size]);
    } catch (Throwable $ex) {
        // Запись в БД не удалась — убираем файл, чтобы на диске не оставалось «сирот», и пробрасываем ошибку
        unlink(UPLOAD_DIR . '/' . $storedName);
        throw $ex;
    }
    return null;
}

// Список файлов пользователя, новые сверху
function listFiles(mysqli $db, int $userId): array
{
    $stmt = $db->prepare(
        'SELECT id, original_name, size, uploaded_at FROM files WHERE user_id = ? ORDER BY id DESC'
    );
    $stmt->execute([$userId]);
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Найти файл по id, но только если он принадлежит этому пользователю (чужие файлы недоступны)
function findFile(mysqli $db, int $id, int $userId): ?array
{
    $stmt = $db->prepare(
        'SELECT id, original_name, stored_name, size FROM files WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([$id, $userId]);
    return $stmt->get_result()->fetch_assoc();
}

// Удалить свой файл: с диска и из БД. false — если такого файла нет
function deleteFile(mysqli $db, int $id, int $userId): bool
{
    $file = findFile($db, $id, $userId);
    if ($file === null) {
        return false;
    }
    $path = UPLOAD_DIR . '/' . $file['stored_name'];
    if (file_exists($path)) {
        unlink($path);
    }
    $stmt = $db->prepare('DELETE FROM files WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    return true;
}

// Размер в удобном виде: байты, КБ или МБ
function formatSize(int $bytes): string
{
    if ($bytes >= 1024 * 1024) {
        return round($bytes / (1024 * 1024), 1) . ' ' . t('unit_mb');
    }
    if ($bytes >= 1024) {
        return round($bytes / 1024, 1) . ' ' . t('unit_kb');
    }
    return $bytes . ' ' . t('unit_b');
}
