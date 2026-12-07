<?php
// Подключаем файл с алгоритмом
require_once 'sort_logic.php';

// Забираем параметр arr из ссылки. Если его нет, даем массив по умолчанию
$arrString = isset($_GET['arr']) ? $_GET['arr'] : '5,2,9,1,5,6';

// Превращаем строку "5,2,9,1" в настоящий массив
$originalArray = [];
if (!empty($arrString)) {
    // Разбиваем строку по запятой
    $parts = explode(',', $arrString);
    foreach ($parts as $part) {
        // Очищаем от случайных пробелов и превращаем в целое число (int)
        $originalArray[] = (int)trim($part);
    }
}

// Вызываем нашу функцию сортировки из файла sort_logic.php
$sortedArray = quickSort($originalArray);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Быстрая сортировка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Сервис сортировки массива (быстрая сортировка)</h2>
    
    <p><strong>Исходная строка (из URL):</strong> <?= htmlspecialchars($arrString) ?></p>
    
    <div style="background-color: #f9f9f9; padding: 15px; border: 1px solid #ccc;">
        <p><strong>Исходный массив:</strong> [<?= implode(', ', $originalArray) ?>]</p>
        <p><strong>Отсортированный массив:</strong> <span style="color: green; font-weight: bold;">[<?= implode(', ', $sortedArray) ?>]</span></p>
    </div>

    <h3>Проверить другие наборы чисел:</h3>
    <ul>
        <li><a href="?arr=10,9,8,7,6,5,4,3,2,1">Обратный порядок (от 10 до 1)</a></li>
        <li><a href="?arr=42,15,8,23,4,16,8,42">Случайные числа (с повторениями)</a></li>
        <li><a href="?arr=1,5,-3,0,12,-8">С отрицательными числами</a></li>
    </ul>
</body>
</html>