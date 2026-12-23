<?php
/* INCLUDE Y REQUIRE son funciones que sirven para añadir otros ficheros a nuestros script
de php.
Include => Inserta en nuestro script un código procednente de otro archivo, si no 
existe ese archivo nos mostrara un 'warning' por pantalla y el script seguirá ejecutandose 
Require => Realiza la misma operación que include, pero en caso de no existir el archivo
o error se mostrará un 'fatal error' y el script no se ejecuta más.
Hay diferentes sintaxis:

    include("ruta_archivo.php");
    include "ruta_archivo.php";
    include_once("ruta_archivo.php");
    include_once "ruta_archivo.php";

    require("ruta_archivo.php");
    require "ruta_archivo.php";
    require_once("ruta_archivo.php");
    require_once "ruta_archivo.php";
*/
    //include("forX.php"); 
    //Acabo de cambiar el nombre del arhivo, al ejecutarlo em salta un error pero
    //me sigue ejecutando el archivo de abajo
    //El codigo de for se ejecuta en nuestro archivo automaticamente
    echo"For---------------------------<br>";
    include "for.php";
    echo"If-else---------------------------<br>";
    //Probemos con require
    //require("if-elseX.php");
    //Al fallar el archivo, no se ejecuta más codigo, osea el archivo de abajo 
    //no termina de ejecutarse 
    require "if-else.php";

    echo"Match---------------------------<br>";
    //Veamos require_once: lo que hará será que lo incluirá solo una vez
    //si lo volvemos a llamar, PHP lo detectará y no lo mostrara
    require_once("match.php");
    require_once "match.php"; //Este codigo no lo ejecutará porque ya lo hemos usado arriba

    echo"If---------------------------<br>";
    include_once("if.php");
    include_once("if.php"); //Este codigo tampoco lo ejecutará
    
?>