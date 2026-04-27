<?php

abstract class CompteBancaire implements Operations {
    // les attributs
    private int $accountNumber;
    protected float $solde;
    // private int $solde;
    private Client $client;

    public function __construct(int $numero, float $solde, Client $client){
        $this->accountNumber = $numero;
        $this->solde = $solde;
        $this->client = $client;
    }

    // getters
    public function getAccountNumber(): int
    {
        return $this->accountNumber;
    }
    public function getSolde(): float
    {
        return $this->solde;
    }
    public function getClient(): Client
    {
        return $this->client;
    }

    // setters
    public function setAccountNumber(int $newaccountNumber): void
    {
        $this->accountNumber = $newaccountNumber;
    }
    public function setSolde(float $solde): void
    {
        $this->solde = $solde;
    }
    public function setClient(Client $client): void
    {
        $this->client = $client;
    }

    // Methodes
    public function deposit(float $amount): void {
        if ($amount < 0) {
            echo "Le montant doit etre positif";
        } else {
            $this->solde += $amount;
            echo "Le solde a été crédité de $amount. Nouveau solde : $this->solde";
        }
    }

    abstract public function withdraw(float $amount);

    public function transfer(float $amount): void {
        echo "Transfer done !";
    }

}








?>