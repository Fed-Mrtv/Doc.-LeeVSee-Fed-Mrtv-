<?php
$values = [10, -5, 20, 0, 15, -1, 100];

$sum = 0;

foreach ($values as $value) {
    if ($value === -1) {
        break; 
    }
    if ($value <= 0) {
        continue; 
    }
    $sum += $value; 
}

echo "Сумма: $sum\n";

