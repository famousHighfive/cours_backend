<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
nav {
    background-color: #1a1a1a;
    padding: 1rem;
    display: flex;
    gap: 20px;
    align-items: center;
    border-bottom: 1px solid #333;
    font-family: sans-serif;
}

nav a {
    color: #e0e0e0;
    text-decoration: none;
    font-weight: 500;
}

nav a:hover {
    color: #3498db;
}

/* Dropdown */
.dropdown {
    position: relative;
}

/* bouton dropdown */
.dropdown-btn {
    color: #e0e0e0;
    cursor: pointer;
}

/* menu caché */
.dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #2a2a2a;
    min-width: 180px;
    border-radius: 6px;
    overflow: hidden;
}

/* liens dropdown */
.dropdown-content a {
    display: block;
    padding: 10px;
}

.dropdown-content a:hover {
    background-color: #3498db;
    color: white;
}

/* 🔥 clé : focus-within */
.dropdown:focus-within .dropdown-content {
    display: block;
}
</style>

<nav>

<?php if (isset($_SESSION['user'])): ?>

    <a href="/">Home</a>

    <!-- Gestion -->
    <div class="dropdown" tabindex="0">
        <span class="dropdown-btn">Gestion ▼</span>
        <div class="dropdown-content">
            <a href="page-cours">Cours</a>
            <a href="page-etudiant">Etudiants</a>

            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="page-user">Users</a>
            <?php endif; ?>
        </div>
    </div>

    <a href="page-contact">Contact</a>

    <!-- Compte -->
    <div class="dropdown" tabindex="0">
        <span class="dropdown-btn">
            <?= htmlspecialchars($_SESSION['user']['username']) ?> ▼
        </span>
        <div class="dropdown-content">
            <a href="page-profile">Profil</a>
            <a href="auth-logout">Logout</a>
        </div>
    </div>

<?php else: ?>

    <a href="page-login">Login</a>
    <a href="page-register">Register</a>

<?php endif; ?>

</nav>