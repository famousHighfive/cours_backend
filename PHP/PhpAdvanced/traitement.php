<?php
session_start();
// declaration des variables
$username = $password = '';
$search = $profil = null;

// tab des users
$users = [
    ['username' => 'Bravo', 'password' => '1234', 'profil' => 'Administrateur'],
    ['username' => 'Mechide', 'password' => '1234', 'profil' => 'Abonnée'],
    ['username' => 'Famous', 'password' => '1234', 'profil' => 'Abonné']
];

// verification des informations de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $username = htmlspecialchars(trim($_POST['username']));
    $password = htmlspecialchars(trim($_POST['password']));

    foreach($users as $user){
        if($user['username'] === $username && $user['password'] === $password){
            $search = true;
            $profil = $user['profil'];
             break;
        }
    }

    // vérification des info de connexion
    if ($search) {
        // start une session et stocker les info
        $_SESSION['username'] = $username;
        $_SESSION['profil'] = $profil;
        // l'heure de connexion
        $_SESSION['timer'] = date("H:i");
        // rediriger vers home.php
        header('Location: home.php');
        exit();
    } else {
        // $_SESSION['error'] = "Username ou mot de passe incorrect";

        header("Location: login.php?error=invalid");
        exit();
    }
}

?>