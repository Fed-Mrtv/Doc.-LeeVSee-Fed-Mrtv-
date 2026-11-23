<?php
$prices = ["Хлеб" => "50", "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => 120];

$valid = [];

foreach ($prices as $name => $price) {
    $value = filter_var($price, FILTER_VALIDATE_FLOAT); 
    if ($value !== false && $value > 0) { 
        $valid[$name] = (float)$value;
    }
}

asort($valid); 

echo "Количество подходящих товаров: " . count($valid) . "\n"; 
foreach ($valid as $name => $price) {
    echo "$name - $price\n";
}

if (empty($valid)) {
    echo "Подходящих товаров нет — массив пуст.\n";
}
