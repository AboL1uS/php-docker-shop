<?php
// Вспомогательные функции для HTTP-запросов и JSON-ответов.

// Отправить данные в формате JSON с HTTP-кодом и завершить скрипт
function sendJson($data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    // JSON_UNESCAPED_UNICODE — кириллица выводится как есть, а не в виде escape-кодов
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Отправить ошибку в едином формате: {"error": "..."}
function sendError(string $message, int $status): never
{
    sendJson(['error' => $message], $status);
}

// Прочитать тело запроса (POST/PUT) как JSON-объект
function readJsonBody(): array
{
    // Тело запроса не попадает в $_POST, если это JSON, поэтому читаем «сырой» поток
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        sendError('Тело запроса должно быть JSON-объектом', 400);
    }
    return $data;
}

// Прочитать из URL необязательный параметр-идентификатор (?id=3). null — если параметра нет.
function readIdParam(string $name): ?int
{
    if (!isset($_GET[$name])) {
        return null;
    }
    $id = filter_var($_GET[$name], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        sendError("Параметр '$name' должен быть положительным целым числом", 400);
    }
    return $id;
}

// Для PUT и DELETE id обязателен
function requireId(?int $id): int
{
    if ($id === null) {
        sendError("Для этого метода нужен параметр id, например ?id=1", 400);
    }
    return $id;
}

// Ответ на неподдерживаемый HTTP-метод
function sendMethodNotAllowed(): never
{
    header('Allow: GET, POST, PUT, DELETE');
    sendError('Метод ' . $_SERVER['REQUEST_METHOD'] . ' не поддерживается', 405);
}
