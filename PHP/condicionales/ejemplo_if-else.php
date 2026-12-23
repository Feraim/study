<?php
$compra_llanta=4;
if($compra_llanta>=5){
$compra_llanta=$compra_llanta*700;
echo $compra_llanta."<br>";
}else{
$compra_llanta=$compra_llanta*800;
echo $compra_llanta."<br>";
}

$notas1=5;
$notas2=5;
$notas3=8;
$resultado=$notas1+$notas2+$notas3;
if($resultado/3<7){
    echo "No ha aprobado<br>";
}else{
    echo "Ha aprobado<br>";
}

?>