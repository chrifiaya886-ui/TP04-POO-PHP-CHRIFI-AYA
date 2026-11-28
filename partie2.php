<?php
echo "===== 2.1 Constructeur avec valeurs par défaut =====" . PHP_EOL;
echo '<br/>';
class Voiture {
    public string $couleur;
    public int $vitesse;

    public function __construct(string $couleur = "Blanche", int $vitesse = 0) {
        $this->couleur = $couleur;
        $this->vitesse = $vitesse;
    }

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }
}

$v1 = new Voiture();               
$v2 = new Voiture("Rouge", 50);    
$v1->afficher();
echo '<br/>';
$v2->afficher();

// 2.1.a
(new Voiture("Noire"))->afficher();   
(new Voiture(120))->afficher();      
 echo '<br/>';                                    
try {
    new Voiture("Rouge", "abc");     
} catch (TypeError $e) {
    echo "TypeError : " . $e->getMessage() . PHP_EOL;
}
echo '<br/>';

class VoiturePromue {
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {}
}
$vp = new VoiturePromue("Verte", 80);
echo '<br/>';
echo "Promotion : {$vp->couleur} / {$vp->vitesse}" . PHP_EOL;
echo '<br/>';
echo PHP_EOL . "===== 2.2 Un seul constructeur (valeurs par défaut) =====" . PHP_EOL;

class Personne {
    public function __construct(
        public string $nom = "",
        public string $prenom = ""
    ) {
        echo "Création " . __CLASS__ . PHP_EOL;
    }

   
    public static function depuisTableau(array $data): self {
        return new self($data['nom'] ?? "", $data['prenom'] ?? "");
    }

    
    public function __destruct() {
echo '<br/>';
        echo "Détruire " . __CLASS__ . " ({$this->prenom} {$this->nom})" . PHP_EOL;
    }
}

$vide = new Personne();                      
echo '<br/>';
$sara = new Personne("Alaoui", "Sara");      
echo '<br/>';
$omar = Personne::depuisTableau(['nom' => 'Idrissi', 'prenom' => 'Omar']);


unset($vide);  
echo "--- après unset(\$vide) ---" . PHP_EOL;
echo '<br/>';
echo PHP_EOL . "===== 2.3 Destructeur =====" . PHP_EOL;
echo '<br/>';
class Auto {
    public function __construct(public string $couleur) {
        echo "Voiture {$this->couleur} créée." . PHP_EOL;
    }
    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . PHP_EOL;
    }
}
echo '<br/>';
$maVoiture = new Auto("Blanche");
unset($maVoiture);                 
echo '<br/>';
echo "Fin de la démo 2.3.a." . PHP_EOL;

echo '<br/>';

$a = new Auto("A");
echo '<br/>';
$b = new Auto("B");
echo '<br/>';
echo "Fin du script (les objets restants vont être détruits)." . PHP_EOL;
