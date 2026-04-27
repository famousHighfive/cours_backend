<?php
function myMessage(){
    echo "Hello  world!";
}
myMessage("Famous");

echo "<br/>";
function highFiveFamily($fname){
    echo "$fname is a good guy";
}
highFiveFamily("Famous");

echo "<br/>";

$a = 10;
$b = &$a;

$a = 20;


echo $a;
echo "<br/>";
echo $b;

echo "<br/>";

function add_five(&$value){
   return $value += 5;
}
$num = 2;
echo add_five($num);
echo "<br/>";
echo $num;




























?>


