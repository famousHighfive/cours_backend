<?php

class CompteCourant extends CompteBancaire{

    // attributs
    private string $typeCard;
    protected float $decouvertAutorise = -100000;

    public function __construct(string $typeCard, int $numero, float $solde, Client $client) {
        $this->typeCard = $typeCard;
        parent::__construct($numero, $solde, $client);
    }

    public function withdraw(float $amount): void
    {
        if (($this->solde - $amount) < $this->decouvertAutorise) {
            echo "Découvert dépassé !";
            return;
        } else {
            $this->solde -= $amount;
            echo "Retrait OK";
        }
}

    public function transfer(float $amount): void {
        echo "Transfer done !";
    }

}


?>