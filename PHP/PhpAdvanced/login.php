<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnCookies&Sessions</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <form action="traitement.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit">
    </form>

    <?php
    if (isset($_GET['error'])) {

        switch ($_GET['error']) {
            case 'invalid':
                echo '<p class="error">Identifiants incorrects</p>';
                break;
                
            case 'logout':
                echo '<p class="success">Déconnexion réussie</p>';
                break;
        }
    }
    ?>
</body>

</html>