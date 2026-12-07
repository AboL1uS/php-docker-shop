<?php

require_once 'drawer_logic.php';

// Берем число из адресной строки. Если ничего нет, берем число 0
$num = isset($_GET['num']) ? intval($_GET['num']) : 0;

// Вызываем нашу функцию
$svg = generateSvgFromNumber($num);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Drawer - Рисование SVG</title>
    <link rel="stylesheet" href="style.css"> <!-- Используем стили из прошлой работы -->
</head>
<body>
    <h2>Сервис рисования SVG объектов</h2>
    
    <p>Переданный параметр num: <strong><?= $num ?></strong></p>
    
    <p>Попробуйте другие значения, кликнув по ссылкам:</p>
    <ul>
        <!-- 650 = размер 20, цвет 2 (синий), форма 2 (эллипс) -->
        <li><a href="?num=650">num=650 (Синий эллипс)</a></li>
        
        <!-- 977 = размер 30, цвет 4 (пурпурный), форма 1 (квадрат) -->
        <li><a href="?num=977">num=977 (Пурпурный квадрат)</a></li>
        
        <!-- 1932 = размер 60, цвет 3 (желтый), форма 0 (круг) -->
        <li><a href="?num=1932">num=1932 (Большой желтый круг)</a></li>
        
        <!-- 1287 = размер 40, цвет 1 (зеленый), форма 3 (треугольник) -->
        <li><a href="?num=1287">num=1287 (Зеленый треугольник)</a></li>
    </ul>

    <div style="text-align: center; margin-top: 30px;">
        <?= $svg ?>
    </div>
</body>
</html>