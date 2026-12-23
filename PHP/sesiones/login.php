<?php
//Somulacion de Login
if($_POST["usuario"]=="Carlos"&&$_POST["clave"]==1234){
    //Si el usuario y contraseña que introducimos por fomrluario es correcto se crearan 
    // las siguientes sesiones
    session_name("LOGIN");
    session_start();
    $_SESSION["Nombre"]="Carlos";
    $_SESSION["Apellido"]="Alfaro";
    $_SESSION["Pais"]="El Salvador";
    //Nos mostrará mensaje de sesiono iniciada
    echo "Sesion iniciada<br>";
}else{
    //Si no nos mostrará mensaje de sesiono iniciada
    echo "Datos incorrectos<br>";
}

?>