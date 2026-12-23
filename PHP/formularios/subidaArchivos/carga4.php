<?php
 
    if(mime_content_type($_FILES["fichero"]["tmp_name"])!="image/jpeg"
    &&mime_content_type($_FILES["fichero"]["tmp_name"])!="image/png"){
    echo "Archivo no permitido";
    exit();
    }

    //En este apartado limitaremos el peso
    /*Lo limitaremos a 3 MB*/
    //Lo pasaremos de bytes a kb
    //Ponemos el limite, que será 3mb * 1024 para pasarlo a kylobytes
    if($_FILES["fichero"]["size"]/1024>1000){ //Creamos la condicion con el limite de kb a superar
        echo "Limite del peso superado";
        exit();
    }

 if(!file_exists("archivos_temporales")){
    if(!mkdir("archivos_temporales",0777)){
    echo "Error al crear carpeta";
    exit();
        }
    }

chmod("archivos_temporales",0777);

if(move_uploaded_file($_FILES["fichero"]["tmp_name"],"archivos_temporales/".
$_FILES["fichero"]["name"] )){
    echo "archivo subido correctamente";
}else{
    echo "archivo no subido correctamente";
}
 

?>