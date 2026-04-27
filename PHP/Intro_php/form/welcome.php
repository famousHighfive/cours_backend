<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <h1>Page de traitement des données du formaulaire</h1>
    Bonjour <?php echo $_POST["name"] ?><br>
    Votre adresse mail est : <?php echo $_POST["email"] ?>
</body>
</html>