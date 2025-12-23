<?php

$age = 133;

echo match(true){
    $age < 13 => "child",
    $age >= 13 && $age <20 => "teenager",
    $age >= 20 && $age <60 => "adult",
    default => "senior" 
};