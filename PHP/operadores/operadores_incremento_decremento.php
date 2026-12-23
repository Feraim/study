<?php
/* Los operadores de incremento y decremento funciona de la siguiente manera.
++ => Incremento
-- => Decremento
Ejemplos:

Preincremento
++$variable
Postincremento
$variable++
Predecremento
--$variable
Postdecremento
$variable--
 */
$numero=10;
echo ++$numero."<br>"; // Primero ejecutamos el incremento y después lo mostramos
echo $numero++."<br>"; // Primero lo mostramos (realiza la acción) y después lo incrementa
echo $numero."<br>";

$numero=15;
echo --$numero."<br>"; // Primero ejecutamos el decremento y después lo mostramos
echo $numero--."<br>"; // Primero lo mostramos (realiza la acción) y después lo decrementa
echo $numero."<br>";
?>