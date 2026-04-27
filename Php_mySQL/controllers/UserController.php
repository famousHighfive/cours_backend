<?php
namespace Controllers;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Config\Database;
use Models\User;

class UserController
{
    private User $userModel;
    private Database $database;
    private \PDO $pdo;

    public function __construct()
    {
        $this->database = new Database();
        $this->pdo = $this->database->connect();
        $this->userModel = new User($this->pdo);
    }
    public function index()
    {
        return $this->userModel->getAll();
    }

    public function updateRole()
    {

        $id = $_POST['id'];
        $role = $_POST['role'];

        // empêcher modification de son propre rôle
        if ($_SESSION['user']['id'] == $id) {
            header("Location: page-user?msg=Impossible de modifier son propre rôle&type=error");
            exit;
        }

        // empêcher non-admin
        if ($_SESSION['user']['role'] !== 'admin') {
            header("Location: page-user?msg=Accès interdit&type=error");
            exit;
        }

        // sécurité rôle
        if (!in_array($role, ['admin', 'user', 'editor'])) {
            header("Location: page-user?msg=Rôle invalide&type=error");
            exit;
        }

        $this->userModel->updateRole($id, $role);

        header("Location: page-user?msg=Rôle mis à jour&type=success");
    }

    public function supprimer($id)
    {

        // empêcher suppression de soi-même
        if ($_SESSION['user']['id'] == $id) {
            header("Location: page-user?msg=Impossible de se supprimer soi-même&type=error");
            exit;
        }

        // empêcher non-admin
        if ($_SESSION['user']['role'] !== 'admin') {
            header("Location: page-user?msg=Accès interdit&type=error");
            exit;
        }

        // suppression autorisée
        $this->userModel->delete($id);

        header("Location: page-user?msg=Utilisateur supprimé&type=success");
    }

    

}



?>