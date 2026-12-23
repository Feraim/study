<?php
$fecha_1="29/11/2026";
$fecha_2="29-12-2026";
$numeros="uno dos tres cuatro cinco";
$array_fecha=explode("/",$fecha_1); //Lo dividiremos con las barras de separacion
//Recibe tres parametros (delimitador, cadena de texto, limitador (opcional))
echo $array_fecha[1]; //Mostrara 11
$array_fecha_2=explode("-",$fecha_2);
echo $array_fecha_2[1];
$array_numeros=explode(" ",$numeros);
echo $array_numeros[1];
?>