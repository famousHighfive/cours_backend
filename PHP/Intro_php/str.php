<?php 
echo strlen("hello Famous");  // affiche la taille du string
echo "</br>";
echo str_word_count("Hello world");  // compte le nombre de mot dans notre string
echo "</br>";
$txt = "I really love PHP";
var_dump(str_contains($txt, "love")); // si le premier arg contient le second arg
echo "</br>";  
echo strpos("Hello world !", "world");  // donne la position de l'index du second arg dans le premier arg
echo "</br>";
var_dump(str_starts_with($txt, "I really"));  // si le premier arg commence par le second arg
echo "</br>";
echo strtoupper($txt);
echo "</br>";
$x = "Hello guys, am Brunel";
echo str_replace("Brun", "Famous", $x);  // remplace la partie de arg2 contenu dans arg1
echo "</br>";
$x = "Hello lovely world!";
$y = explode(" ", $x);
print_r($y);
echo "</br>";
echo substr($x, 6, 5);
echo "</br>";
echo substr($x, 6);
echo "</br>";
echo substr($x, -5, 3);
echo "</br>";


// Conditions
$userAge = 18;

if($userAge >= 18){
    echo("Majeur");   
}else{
    echo "Mineur";
}

echo "</br>";

// Boucle
for($i = 0; $i < 5; $i++){
    echo $i;
    }
    
echo "</br>";

// Tableau
$fruits = ["pomme", "orange"];

echo $fruits[0];

echo "</br>";

// Functions
function greet($name){
    return "hello ". $name;
}

echo greet("Famous");

// GET & POST
$name = $_GET["name"];

// connexion a la base de donnée
$pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");

// protection des données
htmlspecialschars($input);








?>