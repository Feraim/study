<?php
/*
4. Sistema de Registro Seguro con Validación
Objetivo: Manejar formularios (POST), expresiones regulares y encriptación
Descripción: Diseña un formulario de registro que solicite: usuario, correo, contraseña y una foto de perfil.
Lógica:
Valida que los campos no estén vacíos con isset() o empty()
Usa expresiones regulares (preg_match) para verificar que el correo tenga un 
formato válido y que el usuario solo contenga letras y números.
Si la validación es correcta, encripta la contraseña usando un hash y simula el guardado.
Implementa la lógica para subir la foto al servidor
*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    <form action="ejercicio4.php" method="post" enctype="multipart/form-data">
        <label>Usuario:<input type="text" name="usuario"></label><br>
        <label>Correo<input type="email" name="correo"></label><br>
        <label>Foto<input type="file" name="foto" accept=".jpg,.jpeg,.png"></label><br>
        <label>Contraseña<input type="password" name="contrasena"></label><br>
        <input type="submit" value="Enviar">
    </form>
    <?php
        $formulario=[];
        
            if($_SERVER["REQUEST_METHOD"]=="POST"){
            foreach($_POST as $clave=>$valor){
                $formulario[$clave]=$valor;
                
                }
                
                } 
        

        function limpiar(array $formulario){
            $cont=0;
            $error=[];
            foreach($formulario as $clave => $valor){
                switch($clave){
                    case "usuario":
                        if(!isset($valor)||empty($valor)){
                        $error[$clave]="Usuario mal introducido";
                        }else{
                            $cont++;
                        }
                    break;
                    case "correo":
                        if(!isset($valor)||empty($valor)||!preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $valor)){
                        $error[$clave]="Correo mal introducido";
                        
                        }else{
                            $cont++;
                        }
                    break;
                    case "contrasena":
                        if(empty($valor)||!isset($valor)){
                        $error[$clave]="Contraseña mal introducida";
                        
                        }else{
                            $validar=password_hash($valor, PASSWORD_DEFAULT);
                            if(password_verify($valor,$validar)===true){
                               $cont++; 
                            }
                            
                        }
                    break;
                }
            }if($cont===3){
                  $archivos=validarArchivos($_FILES["foto"]);
                return $formulario;
            }else{
                return $error;
            }
        }

        function validarArchivos($archivo){
            if(isset($archivo)){
                if(!empty($archivo["tmp_name"])){
                if(mime_content_type($archivo["tmp_name"])!="image/jpeg" 
                    && mime_content_type($archivo["tmp_name"])!="image/png"){
                        echo "Archivo no permitido";
                        exit();
                    }
                    if(!file_exists("archivos_temporales")){
                        if(!mkdir("archivos_temporales")){
                            echo "No se puede crear la carpeta";
                            exit();
                        }
                    }

                    chmod("archivos_temporales",0777);

                    if(move_uploaded_file($archivo["tmp_name"],"archivos_temporales/".$archivo["name"])){
                        echo "<img src='archivos_temporales/".$archivo['name']."'>";
                    }else{
                        return "Error";
                    }
            }else{
                echo "Foto: Campo vacío";
            }
                     
            }else{
                echo " ";
            }
           
        }


        $formulario=limpiar($formulario);
         foreach($formulario as $clave => $valor){
                    echo $clave." : ".$valor."<br>";
         }
      

    
    ?>
</body>
</html>