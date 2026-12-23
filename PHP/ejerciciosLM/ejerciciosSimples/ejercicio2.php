<?php
/*
2. Generador de Catálogo Dinámico
Objetivo: Dominar arrays y bucles
Descripción: Crea un arreglo multidimensional que contenga productos (nombre, precio, stock).
Lógica:
Usa un bucle foreach para recorrer el arreglo y mostrar los productos en una lista.
Dentro del bucle, utiliza una estructura match para mostrar un mensaje diferente según la disponibilidad 
(ej: "Agotado", "Últimas unidades", "Disponible").
Usa la función para formatear números para mostrar los precios con el símbolo de moneda correcto.
*/

$array_multidimensional=[
    ["nombre"=>"raton", "precio"=>5,"stock"=>2],
    ["nombre"=>"teclado", "precio"=>4,"stock"=>4],
    ["nombre"=>"audifonos", "precio"=>5,"stock"=>0]
];

    foreach($array_multidimensional as $clave=>$valor){ 
        echo $array_multidimensional[$clave]["nombre"]."<br>";
        echo number_format($array_multidimensional[$clave]["precio"],2,",")."€<br>";
        $stock=$valor["stock"];
            echo match(true) {
                $stock<3&&$stock>0=> "Ultimas unidades"."<br>",
                $stock>3 => "Disponible"."<br>",
                $stock<1 =>"Agotado"."<br>",
                default=> "Error"."<br>",
                };
        
        }        

?>