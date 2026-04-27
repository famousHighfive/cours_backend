<?php
$intValue = 100;
$doubleValue = 55.5;
$name = "Famous";
$a = 9.88;

// creer 2 variables x et y
$x = $v = 5;
$z = 8;
$y = "Famous";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <h1>Welcome to my first page PHP</h1>
    <?php
        echo "<p>Hello Highfive🚀🚀🚀 </p>";
        echo "<p>I got $intValue FCFA, now I have $doubleValue </p>";
    ?>
    <h2>Présentation</h2>
        <?= "<p>My name is <span style='color:red'><strong>$name</strong></span></p>";  ?>
        <?php
            echo "$a </br>";
            echo (int) $a;
        ?>

    <h2>Exo w3school</h2>
    <?php
    echo "La variable x = $x, v = $v et y = $y </br>";
    echo "La somme de x et z est égale a : ", $x + $z, "</br>";
    var_dump(5);
    var_dump("Fam");
    var_dump([2, 1, 'txt']);

    // Print

    print "Famous"
    ?>
</body>
</html>