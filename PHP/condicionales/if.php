<?php
/*En php if funciona como condicional, y si se cumple esa condicion
if(codigo){
se realiza esta acción}
*/
if(4==4){
echo"Los valores sin iguales<br>";
}
//Si la condicion no se cumple, el codigo de dentro del if no se ejecuta
if(5==4){
echo"Los valores sin iguales<br>";
}
    echo"Los valores son distintos<br>";
//Hay otra manera de usar los if
if(8<=10):
    echo "Es verdad<br>";
endif;

//Este último se suele usar cuando se usa código HTML+PHP, aunque puedes usar los dos
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php  if(8==8) : //Si no fuera verdad el codigo html no se mostraria?>
        <p>Es verdad perro</p>
    <?php endif?>

    <?php  if(8==8){?>
        <p>Es verdad mage</p>
    <?php }?>
</body>
</html>