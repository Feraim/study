<?php
session_name("CON"); //Para cambiar el nombre de la sesión, se crea antes de la sesion
//session_id("php"); //Modificamos el ID de la sesión, el valor de la ID se llama php desde ahora
session_start(); 
/*Con esta función creamos una sesión, lo que hace es que guarda una cookie
para almacenar el ID de la sesión y se conecte el servidor con el navegador del cliente
Cuándo ocurre esto se crea una cookie llamada "PHPSESSIP"

Vamos a ver las variables de sesión. Se crean de la siguiente forma: 
*/
if(isset($_SESSION['contador'])){
    $_SESSION['contador']++;
}else{
    $_SESSION['contador']=1;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>
<body>
    <br>
    <a href="index.php">Inicio</a>
    <br>
    <a href="cerrar.php">Eliminar sesión</a><br>
    <?php //echo session_id();
    echo "Has recargado esta página ".$_SESSION['contador']." veces";
    //Las variables de sesión se pueden usar en las páginas que tengasn la sesión iniciada
    ?><!--Con esta linea mostramos el valor ID que hemos definido antes-->
</body>
</html>