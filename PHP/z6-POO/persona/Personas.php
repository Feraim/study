<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
require_once("Persona.php");
$persona1=new Persona("Pedro","Escobar", 20);
echo $persona1->mostrarDatos();
?>    
</body>
</html>
