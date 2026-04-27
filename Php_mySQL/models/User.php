<?php
namespace Models;

class User
{
    private \PDO $conn;
    private string $table = "users";
    public int $id;
    public string $username;
    public string $email;
    public string $password;

    public function __construct(\PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $sql = "SELECT id, username, email, role FROM " . $this->table;
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByEmail(string $email)
    {
        $this->email = $email;
        $sql = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $this->email]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function findByUsername(string $username)
    {
        $this->username = $username;
        $sql = "SELECT * FROM " . $this->table . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $this->username]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $this->username = $data['username'];
        $this->email = $data['email'];
        $this->password = $data['password'];

        $sql = "INSERT INTO " . $this->table . " (username, email, password) 
                VALUES (:username, :email, :password)";
        
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':username' => $this->username,
            ':email' => $this->email,
            ':password' => $this->password
        ]);
    }

    public function updateRole($id, $role)
{
    $sql = "UPDATE users SET role = :role WHERE id = :id";
    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':role' => $role,
        ':id' => $id
    ]);
}

    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }



}