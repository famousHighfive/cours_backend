<?php
namespace Models;

class Cours {
    // Attributs
    private \PDO $conn;         
    private string $table = "cours";
    public int $id;
    public string $titre;
    public string $description;

    // Constructeur
    public function __construct(\PDO $db)
    {
        $this->conn = $db;
    }   

    // Methodes

    // Méthode pour récupérer tous les cours
    public function readAll()
    {
        try {
            $query = "SELECT * FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return [];
        }
    }

    /*-----------------------------
    Ajout d'un cours
    ------------------------------*/
    public function create(array $data)
    {
        $this->titre = $data['titre'];
        $this->description = $data['description'];
    
        try {
            $query = "INSERT INTO " . $this->table . " (titre, description) VALUES (:titre, :description)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':titre' => $this->titre,
                ':description' => $this->description
            ]);

        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return null;
        }
    }






}



















?>