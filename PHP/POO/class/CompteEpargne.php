<?php

class CompteEpargne extends CompteBancaire {

    private float $tauxInteret;
    private float $soldeMinimum = 5000;
    public static float $tauxFixe = 1;

public function __construct(float $tauxInteret, int $numero, float $solde, Client $client){

    if ($solde < $this->soldeMinimum) {
        throw new Exception("Le solde initial doit être au moins de 5000");
        return;
    }

    $this->tauxInteret = $tauxInteret;

    parent::__construct($numero, $solde, $client);
}

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            echo "Montant invalide";
            return;
        }

        // Vérifie que le solde ne descend pas sous 5000
        if (($this->getSolde() - $amount) < $this->soldeMinimum) {
            echo "Impossible de retirer : solde minimum de 5000 requis";
        } else {
            $newSolde = $this->getSolde() - $amount;
            $this->setSolde($newSolde);

            echo "Retrait de $amount effectué. Nouveau solde : $newSolde";
        }
    }

        public function transfer(float $amount): void {
        echo "Transfer done !";
    }
}



?>