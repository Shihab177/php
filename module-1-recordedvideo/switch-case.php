<?php


$age = 122;

switch(true){
    case ($age < 13);
    echo "you are child";
    break;

    case($age >= 13 && $age <20);
    echo "you tenager";
    break;
    case($age >= 20 && $age <60);
    echo "Adult";
    break;
    default;
    echo "senior";
}