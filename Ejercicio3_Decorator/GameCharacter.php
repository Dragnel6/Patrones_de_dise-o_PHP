<?php

//Crear un programa donde sea posible añadir diferentes armas a
//  ciertos personajes de videojuegos. Debes utilizar al menos dos
//  personajes para este ejercicio.

//Para llevar a cabo esta tarea, aplica el patrón de diseño Decorator.

interface GameCharacter {
    public function attack();
}

class Warrior implements GameCharacter {
    public function attack() {
        return "Ataque básico de guerrero";
    }
}

class Mage implements GameCharacter {
    public function attack() {
        return "Ataque básico de mago";
    }
}

abstract class WeaponDecorator implements GameCharacter {
    protected $character;
    
    public function __construct(GameCharacter $character) {
        $this->character = $character;
    }
}

class SwordDecorator extends WeaponDecorator {
    public function attack() {
        return $this->character->attack() . " + Ataque con espada";
    }
}

class StaffDecorator extends WeaponDecorator {
    public function attack() {
        return $this->character->attack() . " + Ataque con bastón mágico";
    }
}
