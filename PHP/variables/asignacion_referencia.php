<?php
// La asignación por referencia funciona de la siguiente manera:
$texto="El Salvador";
$variable_1=$texto;
$variable_2=&$texto;
echo $variable_1."<br>";
echo $variable_2."<br>";
$texto="San Salvador";
echo $variable_1."<br>";
echo $variable_2."<br>";
/*Lo que hacemos en la primera variable "variable_1" es:
Copiar el valor de la variable "texto", osea "El Salvador"
Si la variable "texto" se modificara más adelante, el contenido
de "variable_1" no cambiará.
Mientras que en "$variable_2", si los datos de la variable $texto cambia,
también el contenido de la variable.
*/
?>