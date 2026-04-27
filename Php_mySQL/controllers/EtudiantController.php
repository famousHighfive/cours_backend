<?php
namespace Controllers;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Config\Database;
use Models\Etudiants;

class EtudiantController
{
    private Etudiants $etudiantModel;
    private Database $database;
    private \PDO $pdo;

    public function __construct()
    {
        $this->database = new Database();
        $this->pdo = $this->database->connect();
        $this->etudiantModel = new Etudiants($this->pdo);
    }

    private function sanitize($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    public function initialize()
    {
        unset($_SESSION['nom']);
        unset($_SESSION['email']);
        unset($_SESSION['age']);
        unset($_SESSION['id']);
        unset($_SESSION['cours_id']);
        unset($_SESSION['rooms_id']);
    }
    public function index(): array
    {
        return $allData = $this->etudiantModel->readAll();
    }
    public function info(): array
    {
        return $allData = $this->etudiantModel->getInfo();
    }
    public function store(array $data)
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            //Recup assainissement des données
            $validate = [
                'nom' => $this->sanitize($data['nom']),
                'email' => $this->sanitize($data['email']),
                'age' => $this->sanitize($data['age']),
                'cours_id' => (int) $this->sanitize($data['cours_id']),
                'rooms_id' => (int) $this->sanitize($data['rooms_id']),
            ];
            if (!empty($data['nom']) && !empty($data['email']) && !empty($data['age']) && !empty($data['cours_id']) && !empty($data['rooms_id'])) {

                if (!empty($data['add_etudiant']) && $data['add_etudiant'] == 'Ajouter') {

                    $r = $this->etudiantModel->create($validate);
                    header("Location: page-etudiant?msg=succès&type=success");

                }

                exit;
            }
        } else {
            header("Location: page-etudiant?msg=echec&type=error");
            exit;
        }
    }
    public function update(array $data, $id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            //Recup assainissement des données
            $validate = [
                'nom' => $this->sanitize($data['nom']),
                'email' => $this->sanitize($data['email']),
                'age' => $this->sanitize($data['age']),
                'cours_id' => (int) $this->sanitize($data['cours_id']),
                'rooms_id' => (int) $this->sanitize($data['rooms_id']),
            ];
            //create
            // var_dump($data);
            // exit;
            if (!empty($data['nom']) && !empty($data['email']) && !empty($data['age']) && !empty($data['cours_id']) && !empty($data['rooms_id'])) {

                if (!empty($data['update_etudiant']) && $data['update_etudiant'] == 'Modifier') {// update
                    $id = $data['e_id'];

                    $bool = $this->etudiantModel->update($id, $validate);
                    if($bool){
                        $this->initialize();
                        header("Location: page-etudiant?msg=succès&type=success");
                        }else{
                            header("Location: page-etudiant?msg=echec&type=error");
                            }
                            
                            } elseif (!empty($data['reset']) && $data['reset'] == 'Annuler') {// update
                            $this->initialize();
                    header("Location: page-etudiant");
                }
                exit;
            } else {
                header("Location: page-etudiant?msg=Tous les champs sont requis&type=warning");
                exit;
            }

        }
    }
    public function show($id)
    {
        return $this->etudiantModel->find($id);
    }
    public function destroy($id)
    {
        $result = $this->etudiantModel->delete($id);
        if ($result) {
            header("Location: page-etudiant?msg=success&type=success");
            exit();
        } else {
            header("Location: page-etudiant?msg=echec&type=error");
            exit();
        }
    }
    public function edit(int $id)
    {
        $result = $this->etudiantModel->find($id);
        $nom = $result['nom'];
        $email = $result['email'];
        $age = $result['age'];
        $id = $result['id'];
        $cours_id = $result['cours_id'];
        $rooms_id = $result['rooms_id'];

        $_SESSION['nom'] = $nom;
        $_SESSION['email'] = $email;
        $_SESSION['age'] = $age;
        $_SESSION['id'] = $id;
        $_SESSION['cours_id'] = $cours_id;
        $_SESSION['rooms_id'] = $rooms_id;

        header("Location: page-etudiant");
        exit();
    }
}



?>