<?php

function filtrado($datos){
//FUNCION FILTRADO
    foreach($datos as $clave => $valor){
    $datos[$clave]=htmlspecialchars(stripslashes(trim($valor)));
    }
    return $datos;
}

//INTERRUPTOR para mostrar "datos" o "formulario"
$mostrarDatos = false;
//faltan cosas
function validarFormulario(array $datos){
    $numeros=0;
    $errores=["Error"=>"mensaje", "numero"=>"numero"];
    foreach($datos as $clave => $valor){
        switch($clave){
        case "nombre":
                if(empty($valor)||ctype_alpha($valor)!=true){
            $errores["Error"]="El campo nombre tiene un error<br>";
            $errores["numero"]="1<br>";
            return $errores["Error"]." ".$errores["numero"]."<br>";
                }else{
                    $numeros++;
                }
        break;
        case "dni":

            if(empty($valor)||!preg_match('/^[0-9]{8}[A-Z]{1}$/',$valor)||substr("TRWAGMYFPDXBNJZSQVHLCKE",(substr($valor,0,8)%23),1)!=substr($valor,8,1)){
            $errores["Error"]="El campo dni tiene un error<br>";
            $errores["numero"]="2<br>";
            return $errores["Error"]." ".$errores["numero"]."<br>";
                }else{
                    $numeros++;
                }
                
        break;
        case "correo":
                if(empty($valor)||!filter_var($valor,FILTER_VALIDATE_EMAIL)){
            $errores["Error"]="El campo correo tiene un error<br>";
            $errores["numero"]="3<br>";
            return $errores["Error"]." ".$errores["numero"]."<br>";
                } else{
                    $numeros++;
                }
        break;
        case "telefono":
                if(empty($valor)||!is_numeric($valor)||strlen($valor)!=9){
            $errores["Error"]="El campo telefono tiene un error<br>";
            $errores["numero"]="4<br>";
            return $errores["Error"]." ".$errores["numero"]."<br>";
                }else{
                    $numeros++;
                }
        break;
        case "contrasena":
                if(empty($valor)||mb_strlen($valor,"UTF-8")<8){
            $errores["Error"]="El campo contrasena tiene un error<br>";
            $errores["numero"]="5<br>";
            return $errores["Error"]." ".$errores["numero"]."<br>";
                }else{
                    $numeros++;
                }
        break;
           
        }
    }
    if($numeros==5){
        return null;
    }else{
        return $errores;
    }
    //COMPRUEBA EL NOMBRE
    //DNI
    //COMPRUEBA EL EMAIL
    //COMPRUEBA EL TLF
    //COMPRUEBA CONTRASEÑA
    }

if(isset($_POST['btn-signup'])){
   $datos=[
   "nombre" => $_POST["uname"],
    "dni" => $_POST["dni"],
    "correo" => $_POST["email"],
    "telefono" => $_POST["tlf"],
    "contrasena" => $_POST["pass"]
];

$datos=filtrado($datos);
$respuesta=validarFormulario($datos);

if($respuesta === null) { 
    $mostrarDatos = true; }else{
     $error=$respuesta;
//LANZAR LAS FUNCIONES DE FILTRADO Y VALIDACION
}
}

// TERMINAMOS LAS FUNCIONES Y HAY QUE LANZARLAS CUANDO SE PULSE EL BOTON
//$mostrarDatos = true; 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de registro</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
     <!-- SI ESTA TODO CORRECTO -->
    <?php if($mostrarDatos==true): ?>
        <section>
            <article>
                <h2>Datos enviados</h2>
                <p><span>Usuario: </span><?= $datos["nombre"] ?></p>
                <p><span>DNI: </span><?= $datos["dni"] ?></p>
                <p><span>Email: </span><?= $datos["correo"] ?></p>
                <p><span>Teléfono: </span><?= $datos["telefono"] ?></p>
                <p><span>Contraseña: </span><?= $datos["contrasena"] ?></p>
            </article>
        </section>
    <!-- SI FALTAN COSAS SIGO MOSTRANDO EL FORMULARIO -->
    <?php else: ?>
        <section>
            <article>
             
            <form method="post" action="index.php">
                <?php if(isset($error)){ ?>
                    <div id="error" class="error"><?= $error ?></div>
                <?php } ?>
                <table>
                    <tr>
                        <td>
                            <input type="text" name="uname" placeholder="Usuario" autofocus>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="text" name="dni" placeholder="DNI" autofocus>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="text" name="email" placeholder="Email" autofocus>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="text" name="tlf" placeholder="Teléfono" autofocus>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="password" name="pass" placeholder="Contraseña" autofocus>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="submit" name="btn-signup" placeholder="Registrarse">
                        </td>
                    </tr>
                </table>
            </form>
        </article>
    </section>
    <?php
    endif;
    ?>
    </body>
</html>