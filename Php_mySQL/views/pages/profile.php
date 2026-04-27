<?php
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
    <title>Profil</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <?php include_once __DIR__ . '/../partials/header.php'; ?>
    <main class="container">
        <h1>Mon Profil</h1>
        <p><strong>Nom d'utilisateur :</strong> <?= htmlspecialchars($_SESSION['user']['username']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['user']['email']) ?></p>
        <p><strong>Rôle :</strong> <?= htmlspecialchars($_SESSION['user']['role']) ?></p>
    
        <!-- Edit Profil -->
        <a href="/user-profiledit" id="valid">Modifier mon profil</a>
    
    </main>
</body>
</html>