<?php

//Estamos trabajando con distintas versiones de sistemas operativos Windows 7
//  y Windows 10. Al compartir archivos como Word, Excel, Power Point, surgen
//  problemas al abrirlos en Windows 10 debido a la falta de compatibilidad con
//  la versión Windows 7. Debes crear un programa donde Windows 10 pueda aceptar 
// estos archivos independientemente de que sean de versiones anteriores.

//Para ello, aplica el patrón de diseño Adapter.

interface Windows10Interface {
    public function openFile($fileName);
}

class Windows7File {
    public function openOldFile($fileName) {
        return "Abriendo archivo de Windows 7: " . $fileName;
    }
}

class Windows10Adapter implements Windows10Interface {
    private $windows7;

    public function __construct(Windows7File $windows7) {
        $this->windows7 = $windows7;
    }

    public function openFile($fileName) {
        return $this->windows7->openOldFile($fileName) . " (adaptado para Windows 10)";
    }
}

class Windows10 implements Windows10Interface {
    public function openFile($fileName) {
        return "Abriendo archivo nativo de Windows 10: " . $fileName;
    }
}
