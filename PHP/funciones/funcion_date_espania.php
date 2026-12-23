<?php

function diaSemana(){
 date_default_timezone_set("Europe/Madrid");
    $dia=date("l");    
    switch($dia){
        case "Monday":
            $diaS="Lunes";
        break;
        case "Tuesday":
            $diaS="Martes";
        break;
        case "Wednesday":
            $diaS="Miércoles";
        break;
        case "Thursday":
            $diaS="Jueves";
        break;
        case "Friday":
            $diaS="Viernes";
        break;
        case "Saturday":
            $diaS="Sábado";
        break;
        case "Sunday":
            $diaS="Domingo";
        break;
        default:
            echo "Día no válido";
    }
    $mes=date("m");  
    switch($mes){
        case 1:
            $mesM="Enero";
        break;
        case 2:
            $mesM="Febrero";
        break;
        case 3:
            $mesM="Marzo";
        break;
        case 4:
            $mesM="Abril";
        break;
        case 5:
            $mesM="Mayo";
        break;
        case 6:
            $mesM="Junio";
        break;
        case 7:
            $mesM="Julio";
        break;
        case 8:
            $mesM="Agosto";
        break;
        case 9:
            $mesM="Septiembre";
        break;
        case 10:
            $mesM="Octubre";
        break;
        case 11:
            $mesM="Noviembre";
        break;
        case 12:
            $mesM="Diciembre";
        break;
        default:
            echo "Mes no válido";
    }

    $date_espania=$diaS.date(" d ")." de ".$mesM." de ".date(" Y")."<br>";
    $date_espania2=date(" d ")." de ".$mesM." de ".date(" Y");
    echo $date_espania;
    echo $date_espania2;
}


diaSemana();
?>