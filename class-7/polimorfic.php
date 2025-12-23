<?php


abstract class Shape {
    function getArea(){
        echo "calculate area \n";
    }
}

class Circel extends Shape {
    function __construct(private $radius){}

    function getArea()
    {
        return pi() * $this->radius * $this->radius;
    }
 
}

class Rectangle extends Shape{
    function __construct(private $h , private $w){}

    function getArea()
    {
        return $this->h * $this->w;
    }
} 

// $sh = new Shape();
// echo $sh->getArea();

$c = new Circel(5);
displayArea($c);
echo PHP_EOL;
$r = new Rectangle(6,10);
displayArea($r);


function displayArea(shape $s){
    echo "the area is {$s->getArea()}";
}