<?php
$languages = ["PHP", "JavaScript", "Python", "Java"];

echo "Количество элементов: " . count($languages) . "\n"; 

unset($languages[1]); 

echo "Количество после удаления: " . count($languages) . "\n"; 

foreach ($languages as $key => $value) {
    echo "[$key] => $value\n";
}

