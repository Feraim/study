<?php

$ordenador=12;
$precio=$ordenador*700;
if($ordenador<5){
    $precio=$precio-($precio*0.10);
    echo"El precio es $precio<br>";
}elseif($ordenador>=5 && $ordenador<10){
    $precio=$precio-($precio*0.20);
    echo"El precio es $precio<br>";
}elseif($ordenador>=10){
    $precio=$precio-($precio*0.40);
    echo"El precio es $precio<br>";
}

?>