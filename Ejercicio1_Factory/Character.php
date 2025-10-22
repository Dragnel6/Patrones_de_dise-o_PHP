<?php

//Crear un programa que contenga dos personajes: "Esqueleto" y "Zombi". 
// Cada personaje tendrá una lógica diferente en sus ataques y velocidad.
//  La creación de los personajes dependerá del nivel del juego:

// - En el nivel fácil se creará un personaje "Esqueleto".

// - En el nivel difícil se creará un personaje "Zombi".

// Debes aplicar el patrón de diseño Factory para la creación de los personajes.

interface Character {
    public function attack();
    public function getSpeed();
}

class Skeleton implements Character {
    public function attack() {
        return "Ataque con arco: 15 de daño";
    }
    
    public function getSpeed() {
        return "Velocidad: 20";
    }
}

class Zombie implements Character {
    public function attack() {
        return "Ataque cuerpo a cuerpo: 25 de daño";
    }
    
    public function getSpeed() {
        return "Velocidad: 10";
    }
}

class CharacterFactory {
    public static function createCharacter($level) {
        if ($level === "facil") {
            return new Skeleton();
        } else {
            return new Zombie();
        }
    }
}
