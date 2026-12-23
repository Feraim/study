<?php
session_name("LOGIN");
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
<!--Realizamos la validaciónd el formulario-->
    <form action="login.php" method="POST">
    <label>Usuario</label>
    <input type="text" name="usuario" pattern="[a-zA-Z]{3,10}" maxlength="10"> 
    <!--pattern:caracteres permitidos dentro de este input
    [] -> conjunto de caracteres
    Un ejemplo es a-zA-Z: solo permite caracteres de la a la z
    Existen muchas combinaciones/patrones
    {}: Límite de caracteres
    max-length="": no te deja escribir mas de 10 caracteres-->
    <br>
    <label>Clave</label>
    <input type="password" name="clave">
    <br>
    <input type="submit" value="Enviar">
    </form>
    <br>
</body>
</html>