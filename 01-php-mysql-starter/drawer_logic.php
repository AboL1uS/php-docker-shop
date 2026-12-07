<?php
// Функция, которая принимает число, расшифровывает его и отдает код SVG картинки
function generateSvgFromNumber($num) {
    // Убедимся, что это целое число
    $num = intval($num);

   
    $shapeType = $num & 3;           // Читаем 2 бита (числа от 0 до 3)
    $colorType = ($num >> 2) & 7;    // Сдвигаем на 2 бита и читаем 3 бита (цвет 0-7)
    $sizeRaw   = ($num >> 5) & 127;  // Сдвигаем на 5 бит и читаем размер (0-127)

    // 2. РАСШИФРОВКА ПАРАМЕТРОВ
    // Увеличиваем размер для наглядности на экране
    $size = $sizeRaw * 3; 
    if ($size < 50) $size = 50; // Минимальный размер, чтобы фигуру было видно

    // Палитра из 8 цветов
    $colors = ['red', 'green', 'blue', 'yellow', 'purple', 'cyan', 'orange', 'black'];
    $color = $colors[$colorType];

    $svgContent = "";
    
    // Выбор фигуры в зависимости от расшифрованного числа
    switch ($shapeType) {
        case 0: // Круг
            $r = $size / 2;
            $svgContent = "<circle cx='$r' cy='$r' r='$r' fill='$color' />";
            break;
        case 1: // Квадрат
            $svgContent = "<rect width='$size' height='$size' fill='$color' />";
            break;
        case 2: // Эллипс
            $rx = $size / 2;
            $ry = $size / 4;
            $svgContent = "<ellipse cx='$rx' cy='$ry' rx='$rx' ry='$ry' fill='$color' />";
            break;
        case 3: // Треугольник (полигон)
            $svgContent = "<polygon points='0,$size $size,$size " . ($size/2) . ",0' fill='$color' />";
            break;
    }

    // Возвращаем готовый HTML код с тегом <svg>
    return "<svg width='$size' height='$size' style='border: 1px dashed #999; margin: 10px;'>$svgContent</svg>";
}
?>