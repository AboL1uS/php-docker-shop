<?php
// Принудительно заставляем сервер отдавать страницу в UTF-8
header('Content-Type: text/html; charset=utf-8');

// Подключаемся к базе данных. 
$mysqli = new mysqli("db", "user", "password", "appDB");

if ($mysqli->connect_error) {
    die("Ошибка подключения к БД: " . $mysqli->connect_error);
}

// Указываем, что мы хотим общаться с базой данных в кодировке UTF-8
$mysqli->set_charset("utf8mb4");

// Делаем запрос к нашей таблице пользователей
$result = $mysqli->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Таблица пользователей данного продукта</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Фамилия</th>
        </tr>
        <?php
        // Выводим данные из базы в таблицу
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['surname'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <?php
    // Эта функция выведет огромную таблицу с информацией о сервере и версии PHP (как на рисунке 2)
    phpinfo();
    ?>
</body>
</html>