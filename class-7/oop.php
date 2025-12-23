<?php

trait BalanceCalculator {
    function __construct(public $balance){}
    function getBalance(){
        // parent::dosomething();
        return $this->balance."\n";
    }
    
    function withdraw($amount){
        echo "withdraw $amount \n";
         $this->balance -=$amount;
    }
}
trait Depositor {
   function deposit($amount){
    echo "deposit: $amount \n";
     $this->balance +=$amount;
   }
}
class BankAccount {

    use BalanceCalculator;
    use Depositor;
    
    // function dosomething(){
    //     echo "balance:";
    // }
   
  
}

class SavingAccount extends BankAccount {
   public function withdraw($amount){
    if($amount>5000){
        echo "$amount taka tola jabe na .5000 ba er kom tulte parben \n";
        return;
    }
    parent::withdraw($amount);
    
   }
  
}


class currentAccount extends BankAccount {
 public function withdraw($amount){
    if($amount>100000){
        echo "$amount taka tola jabe na . 100000 ba  er kom tulte parben \n";
        return;
    }
    parent::withdraw($amount);
    
   }
}
echo"---saving account \n";
$sa = new SavingAccount(5000);
$sa->deposit(10000);
$sa->withdraw(20000);
echo $sa->getBalance();
echo"--- current account---- \n";
$cu = new currentAccount(200000);
$cu->deposit(10000);
$cu->withdraw(100000);
echo $cu->getBalance();
echo str_repeat("-",20 );


class PersonalAccount {
    use BalanceCalculator;
    use Depositor;
  
   
}



$per = new PersonalAccount(100);
$per->deposit(100);
echo $per->getBalance();


class GiftCard {
    use BalanceCalculator;
}
echo "gift------------- \n";
$gift = new GiftCard(1400);
$gift->withdraw(1300);
echo $gift->getBalance();
