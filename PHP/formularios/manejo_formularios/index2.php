<?php
$asignatura=$_POST['asignatura'];
foreach($asignatura as $asig){
    echo $asig."<br>";
}

$fruta=$_POST['fruta'];
foreach($fruta as $fru){
    echo $fru."<br>";
}
?>