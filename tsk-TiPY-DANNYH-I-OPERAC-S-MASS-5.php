<?php
$names = ["Анна", "Борис", "Вера", "Глеб", "Дарья"];

$shuffled = $names;  
shuffle($shuffled);  

echo "Исходный: " . implode(", ", $names) . "\n";
echo "Перемешанный: " . implode(", ", $shuffled) . "\n";


if (count($names) === count($shuffled)) {
    echo "Количество участников не изменилось: " . count($shuffled) . "\n";
} else {
    echo "Ошибка: количество участников изменилось!\n";
}
