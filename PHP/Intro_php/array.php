<?php

echo "<br/>";

$highfive = array(
    "rdc2" => [
        "Brunel",
        "Famous",
        "Highfive",
        "Renaud",
        "Kenzo"
    ],
    "rdc3" => [
        "Primous",
        "Caleb",
        "Amiel",
        "Steven",
        "Descartes"
    ]
);


// foreach($highfive as $salle => $students){
//     echo "<strong>$salle :</strong><br>";
//     echo "<ul>";
    
//     foreach($students as $name) {
//         echo "<li>$name</li>";
//     }
    
//     echo "</ul>";
// }

echo "<br/>";

// $cars = array("Volvo", "BMW", "Toyota");

// foreach($cars as &$x){
//     echo $x = "Ford <br>";
// }

// ajout a un tableau
$fruits = array("Apple", "Banana", "Cherry");
$fruits[] = "Orange";

var_dump($fruits);

echo "<br/>";

$cars = array("brand" => "Ford", "model" => "Mustang");
$cars["color"] = "Red";
print_r($cars);

echo "<br/>";

array_push($fruits, "Orange", "Kiwi", "Lemon");
var_dump($fruits);

echo "<br/>";

$cars += ["year" => 2000, "model" => "Peugeot"];
var_dump($cars);

echo "<br/>";

array_unshift($fruits, "Orange", "Kiwi", "Lemon");
var_dump($fruits);

echo "<br/>";

$new_fruit = "Orange";
array_splice($fruits, 1, 0, $new_fruit); 
var_dump($fruits);

echo "<br/>";

$fruits1 = array("Apple", "Banana");
$fruits2 = array("Cherry", "Orange");
$result = array_merge($fruits1, $fruits2);
var_dump($result);

echo "<br/>";
var_dump($fruits);
echo "<br/>";
unset($fruits[0]);
var_dump($fruits);

echo "<br/>";

$newarray = array_diff($cars, ["Mustang", 1964]);
var_dump($newarray);

echo "<br/>";

// tableau indexé
$test = array("bru", "nel", "fams");
// tri croissant
sort($test);
print_r($test);
// tri decroissant
echo "<br/>";
rsort($test);
print_r($test);

// tableau associatif
$testAs = array("one" => "bru", "two" => "nel", "three" => "fams");
echo "<br/>";
asort($testAs);
print_r($testAs);
echo "<br/>";
arsort($testAs);
print_r($testAs);
echo "<br/>";
ksort($testAs);
print_r($testAs);
echo "<br/>";
krsort($testAs);
print_r($testAs);

// tab
// echo "<table>";
// echo "<tr><th>Brand</th><th>Stock</th><th>Sold</th></tr>";

// foreach ($cars as $row) {
//   echo "<tr>";
//   foreach ($row as $cell) {
//     echo "<td>" . $cell . "</td>";
//   }
//   echo "</tr>";
// }
// echo "</table>";








?>