<?php 
// Une interface permet de définir les méthodes publiques qu'une classe DOIT implémenter, sans définir comment elles doivent être implémentées.
interface Operations {
    public function deposit(float $amount);
    public function withdraw(float $amount);
    public function transfer(float $amount);
}

?>