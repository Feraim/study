<?php
/*Usaremos la funcion file_exists para saber si el directorio o archivo existe
Si no existe lo creamos para mover loos archivos ahí, si ya existe no hacemos nada.
Si existe nos devolvera un true, sino un false
Le pasaremos como parametro el noombre, debemos estar al mismo nivel
*/
if(!file_exists("archivos_temporales"))
    //Si la carpeta no existe realizará la siguiente acción
    {
    if(!mkdir("archivos_temporales",0777)){ 
        //Al usar !, cambiamos el valor, para que si se puede crear nos lo cree, 
        // y si no puede nos salte este mensaje  
        
        //Usamos mkdir, que lo que hace es crear un directorio o carpeta
        //Como primer parámetro le pasamos nombre que queremos que se llame el archivo
        //Como segundo los permisos sobre el archivo
        echo "Error al crear el directorio<br>";
        exit(); //Para la ejecución del script
    }
}

//Cuando tengamos nuestra carpeta usaremos chmod(); que se usa para dar permisos
//Como primer parametro el nombre del archivo y como segundo, los permisos que le vamos a asignar
chmod("archivos_temporales",0777);
if(move_uploaded_file($_FILES["fichero"]["tmp_name"],"archivos_temporales/".$_FILES["fichero"]["name"])){
//move_uploaded_file(p1,p2) -> Esta función recibira dos parametros
//La ruta del archivo temporal cuando se sube un archivo
//La ruta dónde llevaremos el archivo con su nombre
//Si realiza toda la acción nos dará true, sino nos dará false
//Hay que tener en cuenta el nivel, para usar / o ../
echo"Archivo subido con exsito<br>";
}else{
    echo"Error al subir el archivo<br>";
}
?>