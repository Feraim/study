<?php
/* La sentencia switch es similar a una serie de sentencias IF.
En muchas ocasiones es posible que se quiera comparar la misma variable con 
muchos valores diferentes, y ejecutar una part de código distinta dependiendo de
a que valor es igual.

switch(variable){
case valor1:
    Codigo a ejecutar
break;
case valor2:
    Codigo a ejecutar
break;
default:
    Codigo a ejecutar
    } 
 */

//Ejemplo
$dia=9;
switch($dia){
    case 1:
        echo "Lunes";
    break;
    case 2:
        echo "Martes";
    break;
    case 3:
        echo "Miercoles";
    break;
    case 4:
        echo "Jueves";
    break;
    case 5:
        echo "Viernes";
    break;
    case 6:
        echo "Sabado";
    break;
    case 7:
        echo "Domingo";
    break;
    default:
        echo "Codigo no valido";
    }
?>