<?php
require_once 'class/Operations.php';
require 'class/Car.php';
require 'class/Client.php';
require 'class/CompteBancaire.php';
require 'class/CompteCourant.php';
require 'class/CompteEpargne.php';


// $volkswagen = new Car("Volkswagen", "T-ROC", "Blanc", 200);

// $peugeot = new Car("Peugeot", "3008", "Bleu", 190, 10000);

// // var_dump($volkswagen);


// // echo "La couleur de mon volkswagen est". " " .$volkswagen->getColor();


// var_dump($peugeot);

// echo $peugeot->getMileage();

// echo "L'ancien model de ".$peugeot->getBrand(). " est ".$peugeot->getModel();
// $peugeot->setModel("3009");
// echo "La nouvelle valeur est ".$peugeot->getModel();


// -----------------------------------------------------------------


$bravo = new Client("Bravo", "Highfive", "bravo@yahoo.com");
// afficher les infos
// echo $bravo->getNom();
// echo $bravo->getPrenom();
// echo $bravo->getEmail();

// $test1 = new \GrosPorteur\Car("Volkswagen", "T-ROC", "Blanc", 200);
// $test2 = new \Moyen\Car();
// var_dump($test1);
// var_dump($test2->direBonjour());


// $compte1 = new CompteBancaire(123789456, 20000, $bravo);
// $ce = new CompteEpargne(2.1, 544785213, 6000, $bravo);
// var_dump($ce::$tauxFixe);

// $cc = new CompteCourant(2.1, 75584215, 7000, $bravo);
// $cc->withdraw(80000);
// var_dump($cc->getSolde());
// $cc->withdraw(27000);
// var_dump($cc->getSolde());
// $cc->withdraw(100);
// var_dump($cc->getSolde());
// $compte2 = new CompteBancaire(654897123, 60500, $bravo);
// echo $compte->getSolde();
// echo $compte->withdraw(50000);   // Retirer un montant superieur au solde
// echo $compte->withdraw(5000);    // Retirer un montant inferieur au solde
// echo $compte->deposit(3500);     // Ajouter au solde
// $bravo->addCompte($compte1);
// $bravo->addCompte($compte2);
// var_dump($bravo);

// $compte_courant1 = new CompteCourant("VISA" ,123789456, 20000, $bravo); 
// $compte_epargne1 = new CompteEpargne(2.5,654897123, 60500, $bravo); 
// $compte_courant1->withdraw(2300);
// var_dump($compte_courant1);
// var_dump($compte_epargne1);







?>