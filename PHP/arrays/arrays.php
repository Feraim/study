<?php
//Un array es una lista de datos, ya sean cadenas de texto, numericos o de ambos
//Hay varias maneras de crear un array
//Funcionan con coordenadas, empezando con 0, veamos un ejemplo
$estudiantes=array("Maria","Jose","Patricio","Josefina"); 
//Maria-> 0, Jose -> 1, Patricio -> 2, Josefina ->3
//Para poder mostrar un dato de un array debemos específicar cual queremos
//Si queremos mostrar todos necesitaremos usar un bucle, lo veremos más adelante
echo $estudiantes[2]."<br>";
//Para poder modificar su valor se realiza de la siguiente manera
$estudiantes[3]="Josefa";
echo $estudiantes[3]."<br>";
//Otra manera de declarar un array es usando corchetes -> Más simple
$lista_estudiantes=["Pedro","Mario","Angel","Sergio"];
echo $lista_estudiantes[1]."<br>";

$lista_sin_mas=[3,6,"hola","adios",true]; //Distintos valores numericos
echo $lista_sin_mas[4]."<br>";

//TPOS DE ARRAY

/*Escalares -> Aquellos en los que para acceder a los elementos utilizamos un índice que 
representa la posicion del valor del valor*/ 
$array_escalar=["Sergio",29,"Manuel",true];

/*Asociativos -> Para acceder a los elemntos del array utilizamos la clave asociada con el 
elementro, usando la sintaxis clave=>valor como argumentos*/
$array_asociativo=[
"nombre"=>"Chuty",
"apellidos"=>"Skone",
"edad"=>30];
$array_asociativo["apellidos"]="Gazir";
//En los arrays asociativos para mostrar datos en vez de usar un numero usamos una clave
echo $array_asociativo["apellidos"]."<br>";

/*Multidimensionales -> Un array dentro de otro array, para acceder a sus elementos se 
tienen que indicar los índices de cada una de sus dimensiones: array:[][] => bidimensionales
array: [][][] => tridimensionales etc...*/
$array_multidimensional=[
"nombre"=>"Chuty",
"apellidos"=>"Skone",
"edad"=>30,
"cursos"=>["PHP","HTML","CSS"]];
$array_multidimensional["cursos"][1]="JavaScript";
echo $array_multidimensional["cursos"][1]."<br>";

//Para que cuente los valores que tiene el array suaremos count()
echo count($array_escalar)."<br>";

//Para contarlo en un array Multidimensional
echo count($array_multidimensional,COUNT_RECURSIVE);
?>