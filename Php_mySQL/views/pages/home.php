<?php
use Controllers\CoursController;
use Controllers\EtudiantController;
use Controllers\UserController;

// Accès à la session pour vérifier si l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user'])) {
    header("Location: page-login?msg=Veuillez vous connecter&type=error");
    exit();
}

$coursController = new CoursController();
$etudiantController = new EtudiantController();
$userController = new UserController();

$totalCours = count($coursController->index());
$totalEtudiants = count($etudiantController->index());
$totalUsers = count($userController->index());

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

    <main class="container">
        <section class="hero">
            <h1>Bienvenue, <?= htmlspecialchars($_SESSION['user']['username'] ?? 'Utilisateur') ?> !</h1>
            <p>Gérez vos cours, suivez vos étudiants et organisez votre progression en quelques clics.</p>
            <div class="actions">
                <a href="page-cours" class="btn primary">Voir les cours</a>
                <a href="page-etudiant" class="btn secondary">Liste des étudiants</a>
            </div>
        </section>

        <section class="stats">
            <div class="card">
                <h3><?= $totalCours ?></h3>
                <p>Cours disponibles</p>
            </div>
            <div class="card">
                <h3><?= $totalEtudiants ?></h3>
                <p>Étudiants inscrits</p>
            </div>
            <div class="card">
                <h3><?= $totalUsers ?></h3>
                <p>Utilisateurs</p>
            </div>
        </section>
    </main>

    <style>
        body {
            background-color: #121212;
            color: #f4f4f4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .hero {
            text-align: center;
            padding: 60px 0;
        }

        .hero h1 {
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            color: #bbb;
            max-width: 600px;
            margin: 0 auto 30px;
        }

        .btn {
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin: 10px;
            transition: 0.3s;
        }

        .primary { background-color: #3498db; color: white; }
        .primary:hover { background-color: #2980b9; }

        .secondary { border: 1px solid #3498db; color: #3498db; }
        .secondary:hover { background-color: #3498db; color: white; }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 50px;
        }

        .card {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #333;
        }

        .card h3 {
            font-size: 2rem;
            margin: 0;
            color: #3498db;
        }

        .card p {
            margin: 10px 0 0;
            color: #888;
        }
    </style>
</body>

</html>