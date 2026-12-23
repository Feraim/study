<?php
/* En PHP también se usa los operadores de asignación
Asignar (=),
Sumar y asignar (+=),
Restar y asignar (-=),
Multiplicar y asignar (*=),
Dividir y asignar (/=),
COncatenar y asignar (.=).
*/

//Vemos un pequeño ejemplo
$numero=5;
$numero+=5; //Sería como = $numero=$numero+5; => 10
echo $numero."<br>";
$numero-=2; //Igual a $numero=$numero-2; => 8
echo $numero."<br>";
//Así funciona con multiplicacion y division

//Veamos como funciona con cadena de texto
$frase="Hola como";
$frase.= " estamos"; 
/*Le añadimos el texto al final de la cadena, resultado final = "Hola como estamos",
podemos añadir numero y texto*/
echo $frase;

?>