<?php
// Функция быстрой сортировки (Quick Sort)
function quickSort($arr) {
    // Если в массиве 0 или 1 элемент, он уже отсортирован
    if (count($arr) < 2) {
        return $arr;
    }

    // Берем первый элемент как "опорный"
    $pivot = $arr[0];
    $left = [];
    $right = [];

    // Раскидываем остальные элементы: те что меньше - налево, остальные - направо
    for ($i = 1; $i < count($arr); $i++) {
        if ($arr[$i] < $pivot) {
            $left[] = $arr[$i];
        } else {
            $right[] = $arr[$i];
        }
    }

    // Рекурсивно (вызывая саму себя) сортируем левую и правую части, и склеиваем всё вместе
    return array_merge(quickSort($left), [$pivot], quickSort($right));
}
?>