<?php
/*
5. Formulario de Login Persistente (Sesiones y Cookies)

Objetivo: Mantener el estado del usuario tras enviar el formulario.

Descripción: Crea una pantalla de inicio de sesión.

Lógica:
    - Tras validar las credenciales enviadas por el formulario, inicia una sesión y guarda 
    el nombre del usuario en $_SESSION.
    - Incluye un checkbox de "Recordarme" que, si se marca, cree una cookie en el navegador 
    del usuario para recordar su nombre por una semana.
    - Crea una página de "Bienvenida" que solo sea accesible si la variable de sesión está 
    definida; de lo contrario, usa header para mandarlo al login. 
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="login.php" method="POST">
    <label>usuario <input type="text" name="usuario"></label><br>
    <label>contraseña <input type="password" name="contrasena"> </label><br>
    <label>recordar<input type="checkbox" name="recordar"></label><br>
    <input type="submit" value="Enviar">
    </form>
</body>
</html>