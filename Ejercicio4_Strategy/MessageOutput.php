<?php

//Tenemos un sistema donde mostramos mensajes en distintos tipos de salida, 
// como por consola, formato JSON y archivo TXT. Debes crear un programa donde
//  se muestren todos estos tipos de salidas.

//Para este propósito, aplica el patrón de diseño Strategy.
 

interface OutputStrategy {
    public function output($message);
}

class ConsoleOutput implements OutputStrategy {
    public function output($message) {
        echo "Consola: " . $message . "\n";
    }
}

class JsonOutput implements OutputStrategy {
    public function output($message) {
        echo json_encode(["message" => $message]) . "\n";
    }
}

class FileOutput implements OutputStrategy {
    public function output($message) {
        file_put_contents("message.txt", $message);
        echo "Mensaje guardado en archivo: message.txt\n";
    }
}

class MessageContext {
    private $strategy;

    public function setStrategy(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function showMessage($message) {
        $this->strategy->output($message);
    }
}
