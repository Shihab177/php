<?php

$height =71;

$heightFeet = $height / 12 ;
$heightInc = $height % 12;
$feet = ($height - 11) /12  ;
echo $heightFeet;
echo PHP_EOL;
echo $heightInc;

echo "you are $feet feet $heightInc inc tall";
