<?php
/* If elseif funciona de la misma maneraque else-if de manera anidad, añadiendo opciones
 */
$dia=3;

if($dia==1){
    echo "Lunes<br>";
} elseif($dia==2){
    echo "Martes<br>";
}elseif($dia==3){
    echo "Miercoles<br>";
}elseif($dia==4){
    echo "Jueves<br>";
}elseif($dia==5){
    echo "Viernes<br>";
}elseif($dia==6){
    echo "Sabado<br>";
}elseif($dia==7){
    echo "Domingo<br>";
}else{
    echo"Día no encontrado";
}

//o

if($dia==1):
    echo "Lunes<br>";
elseif($dia==2):
    echo "Martes<br>";
elseif($dia==3):
    echo "Miercoles<br>";
elseif($dia==4):
    echo "Jueves<br>";
elseif($dia==5):
    echo "Viernes<br>";
elseif($dia==6):
    echo "Sabado<br>";
elseif($dia==7):
    echo "Domingo<br>";
else:
    echo"Día no encontrado";
endif;

?>