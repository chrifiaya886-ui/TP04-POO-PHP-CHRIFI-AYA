<?php
class Voiture {
    public string $marque;
    public string $couleur;

    public function setMarque(string $m): void {
        $this->marque = $m;
    }

    public function setCouleur(string $c): void {
        $this->couleur = $c;
    }

    public function afficher(): void {
        echo "Marque : " . $this->marque . " | Couleur : " . $this->couleur . PHP_EOL;
    }
}

// Exercice 0.1 & 0.2
$v1 = new Voiture();
$v1->setMarque("Toyota");
$v1->setCouleur("Gris");
$v1->afficher();
echo '<br/>';
$v2 = new Voiture();
$v2->setMarque("Renault");
$v2->setCouleur("Bleu");
$v2->afficher();
