<?php

// Ejercicio 1 - Factory
$character1 = CharacterFactory::createCharacter("facil");
echo $character1->attack() . "\n";
echo $character1->getSpeed() . "\n";

// Ejercicio 2 - Adapter
$windows7File = new Windows7File();
$adapter = new Windows10Adapter($windows7File);
echo $adapter->openFile("documento.docx") . "\n";

// Ejercicio 3 - Decorator
$warrior = new Warrior();
$warriorWithSword = new SwordDecorator($warrior);
echo $warriorWithSword->attack() . "\n";

// Ejercicio 4 - Strategy
$context = new MessageContext();

$context->setStrategy(new ConsoleOutput());
$context->showMessage("Hola Mundo");

$context->setStrategy(new JsonOutput());
$context->showMessage("Hola Mundo");

$context->setStrategy(new FileOutput());
$context->showMessage("Hola Mundo");
