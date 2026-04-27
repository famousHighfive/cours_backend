<?php
namespace Controllers\Auth;

use Config\Database;
use Models\User;

class AuthController
{
    private User $userModel;
    private Database $database;
    private \PDO $pdo;
    // public int $id;
    // public string $username;
    // public string $email;
    // public string $password;

    public function __construct()
    {
        $this->database = new Database();
        $this->pdo = $this->database->connect();
        $this->userModel = new User($this->pdo);
    }

    // INSCRIPTION
    public function register(array $data)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = htmlspecialchars(trim($data['username']));
            $email = htmlspecialchars(trim($data['email']));
            $password = trim($data['password']);

            if (empty($username) || empty($email) || empty($password)) {
                header("Location: page-register?msg=Champs requis&type=warning");
                exit;
            }

            $existingUserName = $this->userModel->findByUsername($username);
            $existingUser = $this->userModel->findByEmail($email);

            if ($existingUser) {
                header("Location: page-register?msg=Email déjà utilisé&type=error");
                exit;
            }else if ($existingUserName) {
                header("Location: page-register?msg=Username déjà utilisé&type=error");
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $this->userModel->create([
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword
            ]);

            header("Location: page-login?msg=Compte créé&type=success");
            exit;
        }
    }

    // LOGIN
    public function login(array $data)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $email = trim($data['email']);
            $password = trim($data['password']);

            // Trouver le user dans la BDD
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {

                session_start();

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];

                header("Location: /?msg=Bienvenue&type=success");
                exit;

            } else {
                header("Location: page-login?msg=Identifiants invalides&type=error");
                exit;
            }
        }
    }

    // LOGOUT
    public function logout()
{
    // 1. Initialiser la session si ce n'est pas fait
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // 2. Vider toutes les variables de session
    $_SESSION = array();

    // 3. Détruire le cookie de session sur le navigateur
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // 4. Détruire la session sur le serveur
    session_destroy();

    // 5. Redirection
    header("Location: page-login?msg=Déconnecté&type=success");
    exit;
}

}





?>