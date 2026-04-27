<?php
namespace Controllers;

use Config\Database;
use Models\Cours;

class CoursController{
    private Cours $coursModel;
    private Database $database;
    private \PDO $pdo;

    public function __construct()
    {
        $this->database = new Database();
        $this->pdo = $this->database->connect();
        $this->coursModel = new Cours($this->pdo);
    }

    public function index(): array{
        return $allData = $this->coursModel->readAll();
    }

    public function store(array $data){
        $this->coursModel->create($data);
        echo "Nouveau cours ajouté avec succès";
    }
}










?>