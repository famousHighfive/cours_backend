<?php

class Task{
    // Gestion de l'ID unique
    private static int $idCounter = 1;

    // Constantes de statut
    const STATUS_PENDING = 'en cours';
    const STATUS_COMPLETED = 'terminé';

    //Attributs
    private int $id;
    private string $title;
    private string $status;
    private DateTime $createdAt;

    // Constructeurs
    public function __construct(string $title, string $status = self::STATUS_PENDING){
        $this->id = self::$idCounter++;
        $this->title = $title;
        $this->status = $status;
        $this->createdAt = new DateTime();
    }
    // Getters
    
        // Exemple de getter pour voir les infos
    // public function getDetails(): string {
    //     return "Tâche #{$this->id}: {$this->title} [{$this->status}] créée le {$this->createdAt->format('d/m/Y H:i')}";
    // }

    public function getTitle(): string {
        return $this->title;
    }

    public function getStatus(): string {
        return $this->status;
    }

    // Setters
    public function setTitle(string $title): void {
        $this->title = $title;
    }
    public function setStatus(string $status): void {
        if (in_array($status, [self::STATUS_PENDING, self::STATUS_COMPLETED])) {
            $this->status = $status;
        } else {
            throw new InvalidArgumentException("Statut invalide: $status");
        }
    }

}


// Test
// $task1 = new Task("Apprendre le PHP");
// $task2 = new Task("Faire les courses");

// echo $task1->getDetails() . "\n";
// echo $task2->getDetails();


?>