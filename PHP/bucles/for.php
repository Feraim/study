<?php
//Es un bucle que el codigo se ejecuta hasta que se cumple x condicion
/*
for(var;condicion;incre|decre){
codigo a ejecutar
}


for(var;condicion;incre|decre):
codigo a ejecutar
endfor;

*/

for($i=0;$i<=20;$i++){
    echo $i."<br>";
}

for($i=20;$i>=0;$i--):
    echo $i."<br>";
endfor;

for($num1=0;$num1<=12;$num1++){
    echo "7 x ".$num1."=".($num1*7)."<br>";
}

for($num1=12;$num1>=1;$num1--):
    echo "7 x ".$num1."=".($num1*7)."<br>";
endfor;
?>