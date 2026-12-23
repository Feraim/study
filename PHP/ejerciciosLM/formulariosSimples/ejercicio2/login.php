<?php
$user="Pedro";
$password="AbCd1234.";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$usuario=$_POST["usuario"];
$contrasena=$_POST["contrasena"];
if(isset($usuario)&&$usuario==$user&&isset($contrasena)&&$contrasena==$password){
    if(isset($_POST["recordar"])){
        setcookie("usuario",$usuario, time()+60*60*24*30, "localhost", false, false);
      }
    session_name($_POST["usuario"]);
    session_start();
    if(session_name()!=null){
        header("Location:bienvenido.php");  
    }else{
     header("Location:index.php");
    }
      
}else{
    echo "Datos incorrectos"
;}
}
?>