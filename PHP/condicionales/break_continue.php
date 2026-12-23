<?php
/* Para parar una ejecución de codigo podemos usar (BREAK)
Para saltar una ejecución de codigo podemos usar (CONTINUE)
*/


//BREAK

//Primer ejemplo: while>if-else
$contador=1;
while($contador<=20){
    echo $contador."<br>";
    if($contador==10){ //Si llega a 10 usamos BREAK para parar el codigo y no siga
    break;
    }
    $contador++;
}

//Segundo ejemplo= switch>if-else
$pc=['cpu','ram','ssd','SO','GPU'];

foreach($pc as $componentes){
    echo $componentes."<br>";
    if($componentes=='ssd'){ 
    //Si el texto del valor $producto coincide no imprimas mas
    break;
    }
}

//CONTINUE

//Ejemplo 1
$torre=['cpu','ram','ssd','SO','GPU'];

foreach($torre as $componente){
    //Al usar continue, el dato que coincida con la 
    // condicion de continue no lo mostrara por pantalla 
    if($componente=='SO'){ 
    continue;  
    }
    echo $componente."<br>";
   
}

//Ejemplo 2
for($i=1;$i<=20;$i++){
    //Definios la condicion que si el numero esta entre 5 y 7 no se muestre
    if($i>=5 && $i<=7){
    continue;
    }
    echo $i."<br>";
}


?>