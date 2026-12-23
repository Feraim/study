<?php
/* Ciclo while: Ejecuta la porción del programa mientras se cumpla una cierta condición.
Hay dos maneras de usarlo:

while(condicion){
codigo a jecutar
}

while(condicion):
    codigo a ejecutar
endwhile;

Veamoslo con un ejemplo:
 */

$persona=15;
while($persona<18){
    echo "Tienes $persona años, sigues siendo menor de edad<br>";
    $persona++;
}
echo "Felicidades, ya eres mayor de edad";

$duracion=0;

while($duracion<8):
   echo "Tienes $duracion horas trabajada, sigue sigue trabajando<br>";
    $duracion++;
endwhile;
echo "Ya estan tus 8 horas, puedes irte a casa<br>"; 

$dinero=16;
while($dinero>10){
    echo "Te queda dinero, sigue gastando hasta que te queden 10 euros<br>";
    $dinero--; 
}
echo "A casa chavalote<br>";

$inicial=0;
while($inicial<=20){
    echo $inicial."<br>";
    $inicial++;
}

$inicial=20;
while($inicial>=1):
    echo $inicial."<br>";
    $inicial--;
endwhile;

$indice=1;
while($indice<=12){
    echo "5 x ".$indice."=".($indice*5)."<br>";
    $indice++;
}

$indice=12;
while($indice>=1):
    echo "5 x ".$indice."=".($indice*5)."<br>";
    $indice--;
endwhile;

?>