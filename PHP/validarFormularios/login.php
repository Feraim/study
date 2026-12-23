<?php

    //Validacion con preg_match
    //Preg_match() -> Lo que hace es comparar una expresión regular, si este cumple con 
    //la cadena devuelve true, en caso contrario devuleve false
    //Primero parametro se empeiza con / y termina con /
    //Despues de la primera fleka usamos ^ que significa comienzo de la cadena
    //Final de texto
    if(!preg_match("/^[a-zA-Z]$/",$_POST["usuario"])){
    echo "El usuario no coincide con el formato utilizado<br>";
    exit();
    }

    if($_POST["usuario"]=="Carlos"&&$_POST["clave"]==1234){
        session_name("LOGIN");
        session_start();
        $_SESSION["Nombre"]="Carlos";
        $_SESSION["Apellido"]="Alfaro";
        $_SESSION["Pais"]="El Salvador";
        if(headers_sent()){
            echo "<script>window.location.href='index.php';</script>";
        }else{
         header("Location: contador.php"); 
        }
    }else{
        echo "Datos incorrectos<br>";
    }

?>