<?php
// namespace GrosPorteur;
// une classe est un modele de données définissant la structure commune a tous les objets qui seront crées a partir d'elle

// Un objet aussi appelé instance de classe est une representation particuliere de cette classe.
class Car {
    //Attribut : les attributs sont les caractéristiques d'un objet
    private string $brand;
    private string $model;
    private string $color;
    private int $max_speed;
    private float $mileage;

    // Constantes : ils permettent de definir des valeurs rattachées a une classe toute entiere et se fait avec const ! 
    const MAX_MILEAGE = 500000;

    // Une méthode est une action appliquable a un objet. Juste des fonctions classiques. On en dispose 2 grands type : Methode magiques & Methode personelles
    
    // Methodes magiques (fonction déja prévu par le langage) : getter(accesseurs); setter(mutateurs); construct(constructeur)
    
    // constructor
    public function __construct(string $marque, string $modele, string $couleur, int $vitesse_max, float $kilometrage = 0){
        $this->brand = $marque;
        $this->model = $modele;
        $this->color = $couleur;
        $this->max_speed = $vitesse_max;
        $this->mileage = $kilometrage;
    }

    // $this représente l'objet courant ! elle fait réference a lobjet courant pour manipuler ses propres données

    // Un accesseur aussi appelé getter est une methode specifique dont le role est d'acceder aux attributs d'un objet

    // les getters
	public function getBrand(): string {
		return $this->brand;
	}
	public function getModel(): string {
		return $this->model;
	}
	public function getColor(): string {
		return $this->color;
	}
	public function getMaxSpeed(): int {
		return $this->max_speed;
	}
	public function getMileage(): float {
		return $this->mileage;
	}

    // Un mutateur aussi appelé setter est une methode specifique dont le role est de modifier les attributs d'un objet

    // Mutateurs
	public function setBrand(string $brand): void {
		$this->brand = $brand;
	}
	public function setModel(string $model): void {
		$this->model = $model;
	}
	// public function setColor(string $color): void {
	// 	$this->color = $color;
	// }
	public function setMaxSpeed(int $max_speed): void {
		$this->max_speed = $max_speed;
	}
	public function setMileage(float $mileage): void {
		$this->mileage = $mileage;
	}
    public function setColor(string $color): void{
        $color = strtolower($color);
        $allowed_colors = [
            "noir",
			"blanc",
			"rouge",
			"vert",
			"bleu"
        ];
        // Check si la couleur existe bien dans le catalogue
        if(in_array($color, $allowed_colors)){
            $this->color = $color;
        }else{
            $this->color = "noir";      //par défaut
        }
    }

    // Methodes personnelles : sont des fonctions sur mesure qu'il est possible de definir a l'interieur de nos classes

    // Methodes persos
    public function move(float $km): void {
        if($this->mileage + $km < self::MAX_MILEAGE){
            // Une constante peut être accessible depuis l'intérieur de la classe en utilisant le selfmot-clé suivi de l'opérateur de résolution de portée ( ::) suivi du nom de la constante
            $this->mileage += $km;
        }else{
            echo "le moteur vient de lacher...";
        }
    }

    // Visibility : public, private et protected

    // Encapsulation : en POO il consiste a donner une visibilité a des attributs et methodes afin d'en controler leur accès



}































































?>