<?php

echo password_hash("shihab4477",PASSWORD_DEFAULT);
$databasePassword = '$2y$12$vA8bTRXewg8bKxi1qk4gz.p0nQ9teXU8NRc4rDdImQnvrKPnPd9FS';
echo PHP_EOL;
$userInputPassword = "shihab4477";

if(password_verify($userInputPassword,$databasePassword)){
    echo "password mach";
}else{
    echo "password dont mach";
}