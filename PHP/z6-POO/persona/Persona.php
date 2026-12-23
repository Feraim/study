<?php
declare(strict_types=1);
class Persona{
    private string $nombre;
    public string $apellidos;
    private int $anios;

    public function __construct(string $nombre,string  $apellidos,int $anios){
        $this->nombre=$nombre;
        $this->apellidos=$apellidos;
        $this->anios=$anios;
    }

    public function mostrarDatos():string{
        return "Mi nombre es {$this->nombre}, mi apellido es {$this->apellidos} y tengo {$this->anios} años ";
    }
}


?>