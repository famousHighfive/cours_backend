<?php
use Controllers\CoursController;

// Accès à la session pour vérifier si l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user'])) {
    header("Location: page-login?msg=Veuillez vous connecter&type=error");
    exit();
}

$cours = new CoursController();
$c = $cours->index();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des cours</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>

<body>

    <?php include_once __DIR__ . '/../partials/header.php'; ?>

    <h2>Liste des Cours</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($c as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['titre']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <a href="#" id="edit" >Modifier</a>
                        <a href="#" id="del" >Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>