<?php
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = htmlspecialchars($_POST["name"]);
    echo $nom;
}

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
        <form action="" method="POST">
        <div>Name: <input type="text" name="name"></div>
        <div>E-mail: <input type="email" name="email"></div>
        <input type="submit">
    </form>
</body>
</html>