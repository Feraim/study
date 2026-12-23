<?php
    if($_POST["usuario"]=="Carlos"&&$_POST["clave"]==1234){
        session_name("LOGIN");
        session_start();
        $_SESSION["Nombre"]="Carlos";
        $_SESSION["Apellido"]="Alfaro";
        $_SESSION["Pais"]="El Salvador";
        //Es la funcion que usaremos para redireccionar a los sitios web
        //Hay que tener cuidado con los espacion en blanco a la hora de usarlos
        //Ni etiquetas HTML antes de header
        if(headers_sent()){
            //Nos devuelve si hay algun encabezado enviado. True/False
            //En caso de haber encabezado enviados o haber salidas de texto, usaremos js
            //En caso de no haber encabezado enviado, usaremos php
            echo "<script>window.location.href='index.php';</script>";
        }else{
         header("Location: contador.php"); 
        }
    }else{
        echo "Datos incorrectos<br>";
    }

?>