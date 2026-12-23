<?php
/*El ciclo foreach proprociona un modo sencillo de iterar sobre arrays.
For-each funciona sólo sobre arrays y emitirá un error al usarlo con una variable 
diferente.
Existen dos sintaxis:

foreach($array as $valor){
$valor tendra en cada iteración un valor del array
} 

foreach($array as $clave => $valor){
$valor tendra en cada iteración un valor del array
$valor tendrá en cada iteración un valor del array
}
*/

$ordenadores=["Acer","Lenovo","HP","Microsoft","Mac"];
$frutas=[
    'fresas'=>20,
    'manzanas'=>74,
    'platanos'=>8,
    'sandias'=>4
];

foreach($ordenadores as $ordenador){
    echo $ordenador.'<br>';
}

foreach($frutas as $clave=>$fruta){
    echo"$clave:$fruta <br>";
}


//Array multidimensionales
$productos=[
["codigo"=>"A0001", "descripcion"=>"Raton"],
["codigo"=>"A0002", "descripcion"=>"Teclado"],
["codigo"=>"A0003", "descripcion"=>"Monitor"],
["codigo"=>"A0004", "descripcion"=>"Torre"]
];

foreach($productos as $clave=>$producto){
    echo $producto["codigo"]." - " .$producto["descripcion"]."<br>";
}
?>