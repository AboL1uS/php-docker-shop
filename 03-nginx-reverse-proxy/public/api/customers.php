<?php
// Точка входа REST API клиентов: по HTTP-методу выбирает нужный метод контроллера.
require_once __DIR__ . '/../../src/bootstrap.php';

try {
    $controller = new CustomerController(getDb());
    $id = readIdParam('id');

    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            if ($id === null) {
                $controller->index();
            } else {
                $controller->show($id);
            }
            break;
        case 'POST':
            $controller->store(readJsonBody());
            break;
        case 'PUT':
            $controller->update(requireId($id), readJsonBody());
            break;
        case 'DELETE':
            $controller->destroy(requireId($id));
            break;
        default:
            sendMethodNotAllowed();
    }
} catch (Throwable $e) {
    // Подробности ошибки — в лог контейнера, клиенту — общее сообщение
    error_log((string)$e);
    sendError('Внутренняя ошибка сервера', 500);
}
