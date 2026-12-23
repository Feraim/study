<?php
/*
1. Sistema de Evaluación de Empleados
Objetivo: Practicar variables, operadores y estructuras condicionales
Descripción: Crea un script que evalúe el desempeño de un empleado. Define variables para el nombre, 
sueldo_base y puntos_rendimiento (1 a 10).
Lógica:
Si los puntos son 9 o 10, aplica un bono del 20% al sueldo usando operadores de asignación.
Si son entre 5 y 8, el bono es del 10%.
Usa el operador ternario
 para decidir si el empleado recibe una "Mención de Honor" basándote en si sus puntos son mayores a 8.
Muestra el resultado final usando interpolación de variables
. */

$nombre="David";
$sueldo_base=1500;
$puntos_rendimiento=9;
if($puntos_rendimiento>8&&$puntos_rendimiento<=10){
    echo "Tu sueldo es $sueldo_base <br>";    
    $sueldo_base=$sueldo_base+($sueldo_base*20/100);
    echo "Tu sueldo ahora es de $sueldo_base<br>";
    }elseif($puntos_rendimiento>4&&$puntos_rendimiento<9){
        echo "Tu sueldo es $sueldo_base<br>";    
        $sueldo_base=$sueldo_base+($sueldo_base*10/100);
        echo "Tu sueldo ahora es de $sueldo_base<br>";
        }else{
            echo "Tu sueldo es $sueldo_base <br>";
        }
   echo $puntos_rendimiento>8?"Mencion de honor":"Ninguna mencion";
?>