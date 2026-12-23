<?php
//En este apartado veremos la concatenación de variables
$nombre="Fernando";
$apellido="Gómez";
$años=24;
//Hay dos maneras, esta
echo "Mi nombre es $nombre $apellido, tengo $años años <br>";
// y esta
echo "Mi nombre es ".$nombre.$apellido.", tengo". $años ."años";
?>