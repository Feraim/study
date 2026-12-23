<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
//Creamos una variable para guardar los datos que vamos a enviar a traves de formulario 
//Lo mostramos, usando el name del campo como parametro 
$nombre=$_POST["nombre"];
$asignatura=$_POST["asignatura"];
$fruta=$_POST["fruta"];
echo $nombre."<br>".$asignatura."<br>".$fruta;

?>
</body>
</html>