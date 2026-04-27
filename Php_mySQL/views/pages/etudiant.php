<?php 
use Controllers\EtudiantController; 
use Controllers\CoursController;

// Accès à la session pour vérifier si l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['user'])) {
    header("Location: page-login?msg=Veuillez vous connecter&type=error");
    exit();
}

// creation d'une instance de etudiant
$etudiant = new EtudiantController(); 
$t = $etudiant->info(); 

// creation d'une instance de cours
$cours = new CoursController();
$c = $cours->index();

// obtenir les messages de notification
$val = $_GET['msg'] ?? null;
$type = $_GET['type'] ?? 'success';

// var_dump($_GET)
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Infos Étudiant</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <?php include_once __DIR__ . '/../partials/header.php'; ?>

<h1>Informations sur les étudiants et les cours</h1>

<fieldset>

    <legend>Ajouter un nouvel étudiant</legend>

    <form method="POST" action="<?= isset($_SESSION['id']) ? '/etudiant-update' : '/etudiant-create' ?>">

        <?php if(!empty($_SESSION['id'])): ?>
            <input type="hidden" name="e_id" value="<?= $_SESSION['id'] ?? '' ?>">
        <?php endif; ?>
        <div>
            <label for="nom">Nom:</label>
            <input type="text" id="nom" name="nom" value="<?php echo $_SESSION['nom'] ?? '' ?>" required>
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $_SESSION['email'] ?? '' ?>" required>
        </div>
        <div>
            <label for="age">Âge:</label>
            <input type="number" id="age" name="age" value="<?php echo $_SESSION['age'] ?? '' ?>" required>
        </div>
        <div>
            <label for="cours_id">Cours:</label>
            <select id="cours_id" name="cours_id" required>
                <option value="">Selectionner le cours</option>
                <?php foreach ($c as $course): ?>
                    <option 
                    value="<?= htmlspecialchars($course['id']) ?>" 
                    <?= isset($_SESSION['cours_id']) && (int)$_SESSION['cours_id'] === (int)$course['id'] ? 'selected' : '' ?>> <?= htmlspecialchars($course['titre']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="rooms_id">Salle:</label>
            <select id="rooms_id" name="rooms_id" value="<?php echo $_SESSION['rooms_id'] ?>" required>
            <option value="">Selectionner la salle</option>    
            <option value="1" <?= isset($_SESSION['rooms_id']) && $_SESSION['rooms_id'] == "1" ? 'selected' : '' ?>>Salle 1</option>
                <option value="2"  <?= isset($_SESSION['rooms_id']) && $_SESSION['rooms_id'] == "2" ? 'selected' : '' ?>>Salle 2</option>
            </select>
        </div>
        <div>
            <?php if(!empty($_SESSION['id'])): ?>
            <input type="submit" id="valid" name="update_etudiant" value="Modifier">
            <input type="submit" id="valid" name="reset" value="Annuler">
            <?php else: ?>
            <input type="submit" id="valid" name="add_etudiant" value="Ajouter">
            <?php endif; ?>
        </div>
    </form>

    <?php if ($val): ?>
        <div class="alert alert-<?= htmlspecialchars($type) ?>">
            <?= htmlspecialchars($val) ?>
        </div>
    <?php endif; ?>

</fieldset>

<!-- Details suyr les etudiants -->

    <h2>Détails des étudiants</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Âge</th>
            <th>Date d'inscription</th>
            <th>Cours</th>
            <th>Salle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($t as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?> ans</td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
                <td><?= htmlspecialchars($row['titre']) ?></td>
                <td><?= htmlspecialchars($row['room_name']) ?></td>
                <td>
                    <a href="/etudiant-delete?id=<?= $row['id'] ?>" id="del" onclick="return confirm('Es-tu sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">Supprimer</a> 
                    <a href="/etudiant-edit?id=<?= $row['id'] ?>" id="edit">Modifier</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
