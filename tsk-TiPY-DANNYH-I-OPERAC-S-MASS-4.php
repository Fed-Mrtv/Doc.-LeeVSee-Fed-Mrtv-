<?php
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];

$byName  = $scores;
$byScore = $scores;

ksort($byName);  
arsort($byScore); 

print_r($byName);


print_r($byScore);

