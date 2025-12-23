<?php

$myFile = fopen("hello.php","r");

// fwrite($myFile,"hello shihab");

echo fread($myFile,filesize("hello.php"));