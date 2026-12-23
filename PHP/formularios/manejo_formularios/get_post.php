<?php
/* 
Todos los campos deben tener el atributos "name", mediante el cuál recuperamos los datos
En form debemos usar el action para añadir el destino
Hay dos metodos: GET y POST
//Si usamos get -> los datos enviados por el formulario se podrán ver por la URL
//Si usamos post -> los datos enviados por el formulario no podrán ver por la URL
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index1.php" method="get">
        <label>Nombre</label>
        <input type="text" id="nombre" name="nombre"><br>
        <label>Asignatura</label>
        <select id="asignatura" name="asignatura">
            <option value="Ingles" default>Ingles</option>
            <option value="Matematicas">Matematicas</option>
            <option value="E.F.">E.F.</option>
        </select><br>
        <input type="checkbox" name="fruta" id="manzana" value="Manzana">
        <label>Manzana</label><br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>