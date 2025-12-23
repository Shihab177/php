<?php

// $numbers = array(1,4,5,6,767);
// print_r($numbers);
// $arrayLength = count($numbers);
// print_r($arrayLength);
// $numbers[] = 3;
// array_push($numbers,9);
// array_unshift($numbers,1);
// array_pop($numbers);
// array_shift($numbers);
// $numbers[1]=100;
// unset($numbers[2]);
$numbers = [2,4,5,6,7];
$cut =array_slice($numbers,2,1);

print_r($cut);

