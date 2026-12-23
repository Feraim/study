<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de archivosLocal</title>
</head>
<body>
    <h3>Subida de archivos</h3>
    <form action="carga3.php" method="POST" enctype="multipart/form-data">
<!--Vamos a limitar el formato de los archivos
En el Input añadimos un atributo llamado-> accept=".jpg, .png, .jpeg"
Con esto limitamos los formatos de los archivos, cuándo queramos subir un arhivo 
los formatos que no hayamos definido no nos aparecerá por defecto 
-->
        <input type="file" name="fichero" accept=".jpg,.jpeg,.png";><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>

