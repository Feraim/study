<?php
/*
3. Biblioteca de Funciones de Utilidad
Objetivo: Trabajar con funciones propias, strings y fechas
Descripción: Crea un archivo llamado utilidades.php e inclúyelo en tu archivo principal 
usando require
Lógica:
Crea una función que reciba una cadena, la convierta a mayúsculas y cuente cuántas palabras tiene
Crea otra función que devuelva la fecha actual en español siguiendo la lógica del capítulo 41
Llama a estas funciones desde el archivo principal para procesar un texto de prueba y mostrar 
la fecha del sistema.
*/
require("ejercicio3_utilidades.php");
$cadena="Tres tristes tigres trigan trigo en un trigal";
echo minusculas($cadena)."<br>";
echo fecha();
?>
