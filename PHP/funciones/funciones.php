<?php
/* Funciones(propias): COnjusto de instrucciones a la que podemos recurrir 
siempre que queramos. Pueden recibir parámetros y realizar todo tipo de tareas
Número de función válido: COmineza con una letra o guión bajo
Sintáxix:
function nomnre_de_funcion($parametros){
    Codigo de la funcion
}
*/
function saludo(){
        echo "Hola que tal";
}

//Al usar echo no devuelve nada por pantalla, solo muestra lo que le pedimos

//saludo(); //Puedes mostrar el resultado de la función llamandolo
//echo saludo(); //Usando un echo

//Usando una variable
$saludoPersonalizado=saludo().", me llamo Javier <br>";
echo $saludoPersonalizado;

//Veamos funciones con parametros

function saludoPersonalizado($nombre){ 
//Pasamos como parametro $nombre, abajo lo usamos 
    return "Saludos $nombre, que tal estás";
}
//El parametro lo metemos a la hora de llamar a la funcion entre parentesis
echo saludoPersonalizado("Manuel Jaramillo");

?>