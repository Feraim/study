<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Carga de archivos</h3>
    <?php
    //
    /*Le pasamos como argumentos
    echo $_FILES["archivo"];//EL name del input reflejado en todos los demas
    echo $_FILES["archivo"]["name"]."<br>";//Nombre del archivo
    echo $_FILES["archivo"]["tmp_name"]."<br>";//Recibir el nombre de la ruta del archivo temporal
    echo $_FILES["archivo"]["type"]."<br>";//El tipo de archivo que es
    echo $_FILES["archivo"]["error"]."<br>";//Errores
    echo $_FILES["archivo"]["size"]."<br>";//El tamaño del archivo en bytes 
    */
    echo $_FILES["fichero"]["name"]."<br>";
    echo $_FILES["fichero"]["tmp_name"]."<br>";
    echo $_FILES["fichero"]["type"]."<br>";
    echo $_FILES["fichero"]["error"]."<br>";
    echo $_FILES["fichero"]["size"]."<br>";
    ?>
</body>
</html>