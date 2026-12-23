<?php

//Crearemos una condicional simle antes de movel cualquier archivo
//Usaremos mime_content_type -> Sirve para devolver el tipo de formato en formato mime
if(mime_content_type($_FILES['fichero']["tmp_name"])!="image/jpeg"&&
mime_content_type($_FILES['fichero']["tmp_name"])!="image/png" ){
echo "Tipo de archivo no permitido";
exit();
}

if(!file_exists("archivos_temporales")){
        if(!mkdir("archivos_temporales",0777)){
        echo "No se pudo crear la carpeta<br>";
        exit();
        }
}

chmod("archivos_temporales",0777);

if(move_uploaded_file($_FILES['fichero']["tmp_name"],"archivos_temporales/".$_FILES['fichero']['name'])){
    echo "Archivo subido con exito";
}else{
    echo "Error en la subida de archivos";
}
?>