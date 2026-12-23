<?php
require_once("Libro.php");
require_once("Biblioteca.php");

$libro1=new Libro("Erase una vez", "Pedro",200);
$libro2=new Libro("Erase un adios", "Mario",300);
$libro3=new Libro("Erase un hasta luego", "Raúl",100);

$libro3->setPaginas(0);

$bibloteca1=new Biblioteca("Biblioteca central");
$bibloteca1->agregarLibros($libro1);
$bibloteca1->agregarLibros($libro2);
$bibloteca1->agregarLibros($libro3);
$bibloteca1->listarLibros();
$resultados = $bibloteca1->buscarPorAutor("Raul");
echo "Se encontraron " . count($resultados) . " libro(s) <br>";
?>