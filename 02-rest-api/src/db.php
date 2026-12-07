<?php
// Подключение к MySQL. Параметры берутся из переменных окружения, заданных в compose.yaml.
function getDb(): mysqli
{
    // Ошибки mysqli превращаются в исключения mysqli_sql_exception
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $db = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
    $db->set_charset('utf8mb4');
    return $db;
}
