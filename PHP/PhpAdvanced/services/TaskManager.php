<?php
class TaskManager {
    private array $tasks = [];

    // Ajoute une tâche à la liste
    public function addTask(Task $task): void {
        $this->tasks[] = $task;
    }

    // Retourne toutes les tâches
    public function getTasks(): array {
        return $this->tasks;
    }

    // Supprime une tâche
    public function removeTask(Task $task): void {
        $this->tasks = array_filter($this->tasks, fn($t) => $t !== $task);
    }

    public function getPendingTasks(): array {
        return array_filter($this->tasks, fn($task) => $task->getStatus() === Task::STATUS_PENDING);
    }

    public function getCompletedTasks(): array {
        return array_filter($this->tasks, fn($task) => $task->getStatus() === Task::STATUS_COMPLETED);
    }
}


?>