<?php
$i = 1;

while ($i <= 5) {
    if ($i == 2) {
        $i++;      
        continue;  
    }

    echo $i . PHP_EOL;
    $i++;
}

