<?php
use Controllers\UserController;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: page-login?msg=Veuillez vous connecter&type=error");
    exit();
}

$user = new UserController();
$allUser = $user->index();

$val = $_GET['msg'] ?? null;
$type = $_GET['type'] ?? 'error';


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>

<body>
    <?php include_once __DIR__ . '/../partials/header.php'; ?>

    <h2>Liste des Users</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($allUser as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['username']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>

        <td>
            <?php 
            // Vérifie si connecté ET admin
            // ET que ce n'est PAS lui-même
            if (
                isset($_SESSION['user']) &&
                $_SESSION['user']['role'] === 'admin' &&
                $_SESSION['user']['id'] != $user['id']
            ): 
            ?>
                <form action="/user-updaterole" method="POST">
                    <input type="hidden" name="id" value="<?= $user['id'] ?>">

                    <select name="role" onchange="this.form.submit()">
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                    </select>
                </form>

            <?php else: ?>
                <!-- Si c'est lui-même OU pas admin → affichage simple -->
                <?= htmlspecialchars($user['role']) ?>
            <?php endif; ?>
        </td>

        <td>
            <?php 
            // Autoriser suppression UNIQUEMENT si :
            // admin ET pas lui-même
            if (
                isset($_SESSION['user']) &&
                $_SESSION['user']['role'] === 'admin' &&
                $_SESSION['user']['id'] != $user['id']
            ): 
            ?>
                <a href="/user-remove?id=<?= $user['id'] ?>" id="del" onclick="return confirm('Es-tu sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.');">Supprimer</a>
            <?php else: ?>
                <!-- interdit -->
                <span style="color: gray;">Action interdite</span>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>
        </tbody>
    </table>

    <br><br>
    <div>
        <a href="/page-etudiant">Retour à la liste des étudiants</a>
    </div>
    <?php if ($val): ?>
    <div class="alert alert-<?= htmlspecialchars($type) ?>">
        <?= htmlspecialchars($val) ?>
    </div>
<?php endif; ?>
</body>

</html>