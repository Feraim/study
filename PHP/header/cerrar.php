<?php
session_name("LOGIN");
session_start();

session_destroy(); 
//Para cuando al cerrar, redireccionaos a la pagina index.php usaremos js, es otra manera
if(headers_sent()){
    echo "<script>window.location.href='index.php';</script>";
}else{
    header("Location: index.php");
}

?>