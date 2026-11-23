<?php
$prices = [450, 100, 100, 250, 50];

$asc = $prices;   
$desc = $prices;  

sort($asc);   
rsort($desc); 

echo "Исходный: " . implode(", ", $prices) . "\n"; 
echo "Возрастание: " . implode(", ", $asc) . "\n";  
echo "Убывание: " . implode(", ", $desc) . "\n";    
