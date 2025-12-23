<?php
declare(strict_types=1);
//regular function
// function addTwo(){
//     $num1=30;
//     $num2 = 38;
//     echo $num1 + $num2;
     
// }

// addTwo();

//default function

// function sum ($a ,$b=5){
//   $num1 = $a;
//   $num2 = $b;
//   echo $num1 + $num2;
// }

// sum(2 , 10);

// paramiter type function

// function sum (int $a , $b=5){
//   $num1 = $a;
//   $num2 = $b;
//   echo $num1 + $num2;
// }

// sum(2 , 10);

// paramiter multiple type hinting
// function sum (int | float $a , $b=5){
//   $num1 = $a;
//   $num2 = $b;
//   echo $num1 + $num2;
// }

// sum(2.5 , 10);

//nullable type hinting
//  function fullName(string $fastName , ?string $lastName){
//     return $fastName ." ". $lastName;
//  }
//  echo fullName("Shihab",null);

//unlimited number of paramiter
// function sum (...$numbers){
//   print_r($numbers);
// }

// sum( 10,5,56,6,55,54,4,45,5,);


//anonymous function 
// $add = function(){
//   $num1 = 6;
//   $num2 = 6;
//   echo $num1 + $num2;
// };

// $add();


//IIF function 
// (function(){
//     echo "hello IIF";
// })();

//arrow function 
// $sum = fn($a, $b) => $a + $b;
// echo $sum(3, 3);


// function return 
// $sum = fn($a, $b) => $a + $b;
// $sumMultiply = fn ($num) => $sum(3,3) * $num ;
// echo $sumMultiply(4);
