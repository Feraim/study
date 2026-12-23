<?php
    setcookie("Idioma", "es", time()+60*60*24*30, "/","localhost",false,false);
    session_name("LOGIN");
    session_start();    
    $_SESSION["Nombre"]="admin";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logeado</title>
</head>
<body>
    <p>Te has logueado perfectamente</p>
    <a href="ejercicio5_out.php">Salir</a>
</body>
</html>