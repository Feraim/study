<?php
/* En este apartado podremos ver si el la variable esta vacía, nula o definida*/

//is_null -> Si la variable es nula, osea que su valor es null. SI es nula = true, sino false
$ejemplo1="1";
//unset() -> Sirve para eliminar una variable
//unset($ejemplo1);//Eliminamos la variable $ejemplo1
 if(is_null($ejemplo1)){
    echo "La variable es nula<br>";
 }else{
    echo "La variable no es nula<br>";
 }

 //empy() -> Comprobamos si una variable está vacia o no, la diferencia es que sería
 /*
 " " -> Cadena vacía
 0  o 0.0 como numero
 " " -> Cero como string
 null -> Nulo
 false -> falso
 array() -> Array vacío
 */
$ejemplo2=8;
if(is_null($ejemplo2)){
    echo "La variable es nula<br>";
 }else{
    echo "La variable no es nula<br>";
 }

//isset() -> Comprueba si una variable está definida y tiene valor null
$ejemplo3=9;
unset($ejemplo3);
if(isset($ejemplo3)){
    echo "La variable está definida<br>";
 }else{
    echo "La variable no está definida<br>";
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="isset_empty2.php" method="POST">
        <input type="text" name="numero">
        <input type="submit" value="Enviar">
    </form>
</body>
</html>