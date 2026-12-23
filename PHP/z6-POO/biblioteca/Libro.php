<?php
class Libro{
    private string $titulo;
    private string $autor;
    private int $paginas;
    private static int $totalLibrosCreados=0;
    const IDIOMA_DEFAULT='Español';

    public function __construct($titulo, $autor, $paginas){
        $this->titulo=$titulo;
        $this->autor=$autor;
        $this->paginas=$paginas;
        self::$totalLibrosCreados++;
    }

    public function getTitulo(){
        return $this->titulo;
    }

    public function getAutor(){
        return $this->autor;
    }

    public function getPaginas(){
        return $this->paginas;
    }

    public function setPaginas($paginas){
        if($paginas<1){
            $paginas=1;
        }
        $this->paginas=$paginas;
    }

    public function describir(){
        echo "El libro se llama $this->titulo, el autor $this->autor, y tiene $this->paginas páginas";
    }

    public static function getTotalLibros(){
        return self::$totalLibrosCreados;
    }
}

?>