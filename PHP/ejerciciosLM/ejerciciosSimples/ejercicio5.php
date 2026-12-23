<?php
/*
5. Control de Acceso y Persistencia Objetivo: Aplicar sesiones, cookies y redireccionamiento
Descripción: Crea un sistema de "Login" básico (puedes usar datos quemados en variables).
Lógica:
Al iniciar sesión correctamente, guarda el nombre del usuario en una variable de sesión
Crea una cookie que recuerde el idioma preferido del usuario por 24 horas.
Si el usuario intenta entrar a una página "privada" sin estar logueado, usa la función header 
para redireccionarlo al login.
Crea un script de "logout" que destruya la sesión y elimine las cookies.
*/
$user="admin";
$password="Inf0rm4t1c0.1234-";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
</head>
<body>
    <form  action="ejercicio5.php" method="POST">
      <label>Usuario:<input type="text" name="usuario"></label><br>
        <label>Contraseña<input type="password" name="contrasena"></label><br>
        <input type="submit" value="Enviar">
    </form>
<?php
$credenciales=[];
if($_SERVER["REQUEST_METHOD"]=="POST"){
$usuario=$_POST["usuario"];
$contraseña=$_POST["contrasena"];
    if($usuario==$user&&$contraseña==$password){
        header("Location: ejercicio5_index.php");
    }else{
        header("Location: ejercicio5.php");
    }
}

?>
</body>
</html>