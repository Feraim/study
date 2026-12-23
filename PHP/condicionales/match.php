<?php
/* Es similar a switch, pero este es mas moderno y usa patrones
En vez de solo comparar los datos
*/
$numero=20;

$x=5;
$y=15;
$z=10;
$c=2;

$numeros=match($numero){
$x=>"Valor igual a x",
$y=>"Valor igual a y",
$z,$c=>"Valor igual a z",
default=>"No coincide con niguna variable"
};
echo $numeros."<br>";

//Tambén podemos usarlo con booleanos
$edad=12;

$verificarEdad=match(true){
    $edad>=60=>"Eres de la tercera edad",
    $edad==18=>"Eres mayor de edad",
    $edad>=14=>"Eres menor de edad",
    default => "Eres un niño"
};
echo $verificarEdad."<br>";
return match (strtolower($tipo)) {
    'admin' => 'Administrador',
    'user' => 'Usuario',
    default => 'Invitado',
};   
?>