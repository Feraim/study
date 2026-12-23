<?php
/* La estructura do-while es similar a la while, 
excepto que la expresion verdadera es verificada al final de cada iteracion
La sitaxsis es la siguiente:
do{
codigo a ejecutar
}while(condicion);
*/
$numero=0;
do{
    echo $numero."<br>";
    $numero++;
}while($numero<=20);

$numero=20;
do{
    echo $numero."<br>";
    $numero--;
}while($numero>=0);

$num1=1;
do{
echo "7 x ".$num1."=".($num1*7)."<br>";
$num1++;
}while($num1<=12);
$num2=12;
do{
echo "7 x ".$num2."=".($num2*7)."<br>";
$num2--;
}while($num2>=0);
?>