<?php
// Общая подготовка для всех точек входа API.

// Предупреждения PHP не выводим в ответ — они испортили бы JSON. Они попадают в лог контейнера.
ini_set('display_errors', '0');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/http.php';
require_once __DIR__ . '/entities/Customer.php';
require_once __DIR__ . '/entities/Order.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/controllers/OrderController.php';
