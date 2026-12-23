<?php
//Las constantes siempre se declaran en mayusculas, empieza por un guion bajo 
//Son datos que no varían
//Las constantes se declaran de dos maneras
define("NOMBRE","Guilermo"); 
const APELLIDO="Gómez";
//Intentaremos cambiar el dato
//define("NOMBRE","565"); --> Si lo intentamos nos saltará error
echo NOMBRE." ".APELLIDO."<br>";
//También podemos añadir una array a una constante
define("LISTA",array(2,5,7,9,0));
echo LISTA[2];
?>