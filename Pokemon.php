<?php

class Pokemon {
    private $name;
    private $hp;
    private $attack;
    private $defense;
    private $initiative;
    private $type;


    public function __construct($name, $hp, $attack, $defense, $initiative, $type) {
        $this->name = $name;
        $this->hp = $hp;
        $this->attack = $attack;
        $this->defense = $defense;
        $this->initiative = $initiative;
        $this->type = $type;
    }

    public function getName(){
        return $this -> name;
    }

    public function setName($value) {
        $this -> name = $value;
    }

    public function getHp(){
        return $this -> hp;
    }

    public function setHp($value) {
        $this -> hp = $value;
    }

    public function getAttack(){
        return rand(10, 20);
    }

    public function setAttack($value) {
        $this -> attack = $value;
    }

    public function getDefense(){
        return $this -> defense;
    }

    public function setDefense($value) {
        $this -> defense = $value;
    }

    public function getInitiative(){
        return rand(50, 200);
    }

    public function setInitiative($value) {
        $this -> initiative = $value;
    }

    public function getType(){
        return $this -> type;
    }

    public function setType($value) {
        $this -> type = $value;
    }

    public function receiveAttack($value, $type) {
        if (
            ($this->type == "feu" && $type == "eau") ||
            ($this->type == "eau" && $type == "plante") ||
            ($this->type == "plante" && $type == "feu")
        ) {
            $damage = $value * 1.25;
            echo "Attaque super efficace ! ";
        } else {
            $damage = $value;
            echo "Attaque normale ";
        }

        $isCritical = rand(1, 100) <= 10;

        if ($isCritical) {
            $damage *= 1.5;
            echo "COUP CRITIQUE ! ";
        }

        $damage = (int) round($damage);
        echo "(-{$damage} HP)<br>";

        $this->hp -= $damage;

        if ($this->hp < 0) {
            $this->hp = 0;
        }
    }

    public function Attack() {
        return $this->attack . "," . $this->type;
    }


}