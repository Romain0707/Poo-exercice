<?php
class Voiture {
    private $couleurs;
    private $nbPortes;
    private $marques;
    private $kilometres;
    private $essences;
    private $phares;
    private $compteurs;

    private $reservoir;

    public function __construct($couleurs = 'blanche', $nbPortes = 4, $marques = 'Renault', $kilometres = '20', $essences = 60, $phares = false, $compteurs = 0, $reservoir = 60) {
        $this->couleurs = $couleurs;
        $this->nbPortes = $nbPortes;
        $this->marques = $marques;
        $this->kilometres = $kilometres;
        $this->essences = $essences;
        $this->phares = $phares;
        $this->compteurs = $compteurs;
        $this->reservoir = $reservoir;
    }

    public function getMarque(){
        return $this -> marques;
    }

    public function setMarque($marque) {
        $this -> marque = $marque;
    }

    public function getNbPortes(){
        return $this->nbPortes;
    }

    public function setNbPortes($nbPortes) {
        $this -> nbPortes = $nbPortes;
    }

    public function getCouleurs(){
        return $this -> couleurs;
    }

    public function setCouleurs($couleurs) {
        $this -> couleurs = $couleurs;
    }

    public function getKilometre(){
        return $this -> kilometres;
    }

    public function setKilometre($value) {
        $this -> kilometres = $value;
    }

    public function getEssence(){
        return $this -> essences;
    }

    public function setEssence($value) {
        $this -> essences = $value;
    }

    public function getPhares(){
        return $this -> phares;
    }

    public function setPhare($value) {
        $this -> phares = $value;
    }

    public function getReservoir(){
        return $this -> reservoir;
    }

    public function setReservoir($value) {
        $this -> reservoir = $value;
    }

    public function rouler($value){
        $this->compteurs += $value;
        $this->essences -= ($value * 0.25);
    }

    public function allumerPhares() {
        if($this->phares == false) {
            $this->setPhare(true);
        } else {
            $this->setPhare(false);
        }
    }

    public function faireLePlein() {
        echo 'Tu as fait le plein<br>';
        $this->essences = $this->reservoir;
    }

    public function tableauBord() {
        echo "Il vous reste " . $this->essences . "L d'éssence sur le réservoir de " . $this->reservoir . "L.<br>";
        echo 'la voiture à rouler ' . $this->compteurs . ' km<br>';
        if($this->phares == true) {
            echo 'Les phares sont allumé<br>';
        } else {
            echo 'Les phares sont éteind<br>';
        }
    }
}