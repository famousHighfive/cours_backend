<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user'])) {
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '/';
    header("Location: " . $redirect);
    exit();
}
$val = $_GET['msg'] ?? null;
$type = $_GET['type'] ?? 'error';
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <?php include_once __DIR__ . '/../partials/header.php'; ?>

<h2>Inscription</h2>

<form method="POST" action="/auth-signup">
    <input type="text" name="username" placeholder="Nom complet" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <input type="submit" value="S'inscrire">
</form>

<?php if ($val): ?>
    <div class="alert alert-<?= htmlspecialchars($type) ?>">
        <?= htmlspecialchars($val) ?>
    </div>
<?php endif; ?>

</body>
</html>