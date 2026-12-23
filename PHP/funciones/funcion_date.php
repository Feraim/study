<?php
date_default_timezone_set("Europe/Madrid");
//Le pasamos las zonas de donde queremos coger el horario "España/Madrid"
$date_españa=date("d-m-Y");
echo $date_españa; 
//Cogemos date y lo metemos en una variable, con el formato que queramos
//DIA
//d -> día
//w -> representación numérica del dia de la semana
//z -> día del año(comenzando por 0)

//SEMANA
//l -> representacion textual completa del día de la semana 


//MES
//m -> mes
//d -> día del mes, 2 digitos con ceros iniciales
//D -> Representacion textual de un día, con 3 letras
//j -> día del mes sin ceros iniciales
//Podemos elegir los separadores que queramos (-,/...)
//F -> Representación textual completa de un mes en inglés
//m -> Representación numérica de un mes, con ceros iniciales
//M -> Representación textual corta de un mes, tres letras
//n -> Representación numérica de un mes, sin ceros iniciales

//AÑO
//Y -> año 4 digitos
//y -> año en dos digitos

//HORA
//a -> am o pm en minuscula
//A -> am o pm en Mayuscula
//B -> Hora internet
//g -> formato 12 horas de horas sin ceros inciales
//G -> formato 24 horas de horas sin ceros inciales
//h -> formato 12 horas de horas con ceros inciales
//H -> formato 24 horas de horas con ceros inciales
//i -> minutos con ceros iniciales
//s -> segundos con ceros iniciales

?>