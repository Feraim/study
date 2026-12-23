<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
$nombre=$_POST["nombre"];
$platos=$_POST["platos"];
$cantidad=$_POST["cantidad"];
$precioArroz=7;
$precioTomate=5;
$precioEnsalada=6;
if(isset($nombre)){
    echo $nombre."<br>";
}else{
    echo "Vuleve a introducir el nombre<br>";
}
if(isset($platos)){
    echo $platos."<br>";
}else{
    echo "Vuelve a introducir el plato<br>";
}
if(isset($cantidad)){
  echo $cantidad."<br>";
}else{
    echo "Vuelve a introducir la cantidad<br>";
}  

if($platos=="arroz"){
    echo ($precioArroz*$cantidad)."€";
    }else if($platos=="tomate"){
    echo ($precioTomate*$cantidad)."€";
    }else{
    echo ($precioEnsalada*$cantidad)."€";
    }
}
?>