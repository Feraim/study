<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de archivos</title>
</head>
<body>
    <h3>Subida de archivos</h3>
    <form action="carga.php" method="POST" enctype="multipart/form-data">
    <!-- Se suele enviar siempre usando POST
        Añadimos un atributo llamado enctype="multipart/form-data"
        Cuando enviamos un archivo y recibirlo usamos $_files
    -->
        <input type="file" name="fichero"><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>

