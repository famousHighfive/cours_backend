<?php
// Accès à la session pour vérifier si l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user'])) {
    header("Location: page-login?msg=Veuillez vous connecter&type=error");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <?php include_once __DIR__ . '/../partials/header.php'; ?>
    <h2>Contactez-nous !</h2>
    </body>
</html>