<?php
class Client
{
    // Creation des attributs
    private string $nom;
    private string $prenom;
    private string $email;
    private array $comptes = [];

    // Creation du constructeur
    public function __construct(string $nom, string $prenom, string $email)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
    }

    // Creation des getters (accesseurs)
    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
    public function getComptes(): array
    {
        return $this->comptes;
    }


    // creation des setters (Mutation)
    public function setNom(string $newNom): void
    {
        $this->nom = $newNom;
    }
    public function setPrenom(string $newPrenom): void
    {
        $this->prenom = $newPrenom;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    // Methode
    public function addCompte(CompteBancaire $compte): void {
        $this->comptes[] = $compte;
    }
}







?>