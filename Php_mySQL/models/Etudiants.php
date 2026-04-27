<?php
namespace Models;
// cette class va nous permettre de faire les opérations de base de données sur la table etudiants
class Etudiants
{
    // Attributs
    private \PDO $conn;
    private string $table = "etudiants";
    public int $id;
    public string $nom;
    public string $email;
    public int $age;
    public int $cours_id;
    public int $rooms_id;

    // Constructeur
    public function __construct(\PDO $db)
    {
        $this->conn = $db;
    }

    // Methodes

    
    // Méthode pour récupérer tous les étudiants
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
    // Méthode pour récupérer les informations des étudiants avec les titres de cours et les noms de salles
    public function getInfo()
    {
        try {
            // On sélectionne les colonnes précises en utilisant des alias pour éviter les conflits
            $query = "SELECT e.id, e.nom, e.email, e.age, e.created_at, c.titre, r.room_name 
                  FROM " . $this->table . " as e 
                  INNER JOIN cours as c ON c.id = e.cours_id 
                  INNER JOIN rooms as r ON r.room_id = e.rooms_id GROUP BY e.id, e.nom, e.email, e.age, e.created_at, c.titre, r.room_name";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);

        } catch (\PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return null;
        }
    }
    // Création d'un nouvel étudiant
    public function create(array $data)
    {
        // affectation des données aux propriétés de la classe
        $this->nom = $data['nom'];
        $this->email = $data['email'];
        $this->age = $data['age'];
        $this->cours_id = $data['cours_id'];
        $this->rooms_id = $data['rooms_id'];

        try {
            // requete SQL avec des paramètres nommés
            $sql = "INSERT INTO " . $this->table . " (nom, email, age, cours_id, rooms_id) VALUES (:nom, :email, :age, :cours_id, :rooms_id)";

            // Préparation de la requete
            $stmt = $this->conn->prepare($sql);

            // Exécution de la requete avec les données liées aux paramètres nommés
            return $stmt->execute([
                ":nom" => $this->nom,
                ":email" => $this->email,
                ":age" => $this->age,
                ":cours_id" => $this->cours_id,
                ":rooms_id" => $this->rooms_id
            ]);
        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return [];
        }
    }
    // Affichage d'un étudiant en particulier en fonction de son id
    public function find(int $id)
    {
        $this->id = $id;
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$this->id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return [];
        }

    }

    // Supression
    public function delete(int $id)
    {
        $this->id = $id;
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id=:id";
            $stmt = $this->conn->prepare($query);

            return $stmt->execute([':id' => $this->id]);
        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return [];
        }
    }

    // Modification
    public function update(int $id, array $data)
    {
        $this->id = $id;
        $this->nom = $data['nom'];
        $this->email = $data['email'];
        $this->age = $data['age'];
        $this->cours_id = $data['cours_id'];
        $this->rooms_id = $data['rooms_id'];

        try {
            $query = "UPDATE " . $this->table . " SET nom=:nom, email=:email, age=:age, cours_id=:cours_id, rooms_id=:rooms_id WHERE id=:id";
            $stmt = $this->conn->prepare($query);

            return $stmt->execute([
                ':nom' => $this->nom,
                ':email' => $this->email,
                ':age' => $this->age,
                ':cours_id' => $this->cours_id,
                ':rooms_id' => $this->rooms_id,
                ':id' => $this->id
            ]);
        } catch (\PDOException $e) {
            echo "Erreur" . $e->getMessage();
            return [];
        }
    }








}









?>