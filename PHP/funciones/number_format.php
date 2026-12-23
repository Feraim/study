<?php
//Formatear cantidades monetarias
//Sintaxis number_format(cantidad, decimales, separador_decimal, separador_millar);
//Podemos usarlo sin 1,2,4 parametros, siempre con el 3
$cantidad1=1233.32;
$cantidad2=28485.31;
echo number_format($cantidad1,2,"."," "); //Podemos asignarlo a una variable

?>