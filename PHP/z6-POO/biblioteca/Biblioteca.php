<?php
require_once('Libro.php');

class Biblioteca{
private string $nombre;
private array $libros=[];
private static int $instancias=0;
public function __construct($nombre){
    $this->nombre = $nombre;
    self::$instancias++;
}

public function getNombre(){
    return $this->nombre;
}

public function agregarLibros(Libro $libro){
$this->libros[]=$libro;
}

public function listarLibros(){
    if(count($this->libros)===0){
        echo "No hay libros";
        return;
    }
    foreach($this->libros as $libro){
        $libro->describir();
    }

}

public function buscarPorAutor(string $autor){
    $resultado = [];
    foreach($this->libros as $libro){
        if(strtolower($libro->getAutor()) === strtolower($autor)){
            $resultado[] = $libro;
        }
    }
    return $resultado;
}

public static function getIntancias(){
return self::$instancias;
}



}
?>