<?php
$names = ['Анна', 'Олег', 'Мария', 'Игорь', 'Мария'];
$searchName = 'Мария';

$found = false; 

foreach ($names as $name) {
    if ($name === $searchName) {
        echo "Имя найдено\n";
        $found = true;
        break; 
    }
}

if (!$found) {
    echo "Имя не найдено\n";
}
