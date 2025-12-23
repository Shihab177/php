<?php


interface Flyable{
 function fly();
}

interface SwimAble{
  function swim();
}

interface Walkable{
  function walk();
}

abstract class Hybrid implements Flyable,Walkable{

}

class Fish implements SwimAble{
    function swim(){

    }
}
class Bird extends Hybrid{
   function fly(){

   }
   function walk()
   {
    echo "bird walking \n";
   }
}

class Human implements SwimAble,Walkable{
  function swim(){

  }
  function walk()
  {
    echo "human walking \n";
  }
}
function registerForWalkingCompetition(Walkable $object){
  echo "you are welcome \n";
}

function startWalking(Walkable $object){
   $object->walk();
}

$f= new Fish();
$b = new Bird();
$h = new Human();

registerForWalkingCompetition($b);
registerForWalkingCompetition($h);
// register($f);
startWalking($b);
startWalking($h);

