<?php
//Las estructuras condicionales anidadas son if-else dentro de otros 
/*
if(condicion){
    if(condicion){
    bloque de codigo a ejecutar si la condicion es TRUE
        }else{
            bloque de codigo a ejecutar si la condicion es FALSE
        }
    }elseif(condicion){
    bloque de codigo a ejecutar si la condicion es TRUE
    }else{
        bloque de codigo a ejecutar si la condicion es FALSE
        }

*/
//Veamoslo con un ejemplo
$edad=60;
$genero="mujer";
if($genero=="hombre"){
    if($edad>=60){
        echo "Este hombre puede jubilarse<br>";
        }else{
            echo "Este hombre no puede jubilarse<br>";
        }
    }elseif($genero=="mujer"){
            if($edad>=54){
            echo "Esta mujer puede jubilarse";
        }else{
            echo "Esta mujer no puede jubilasre<br>";
        }

        }else{
            echo "Error<br>";
        }

?>