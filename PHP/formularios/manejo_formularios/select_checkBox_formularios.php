<?php
//Veamos como funciona selesct y checkbox multiple
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <form action="index2.php" method="POST">
        <label>Asignatura</label><br>
        <select id="asignatura" name="asignatura[]" multiple>
            <option value="Ingles" >Ingles</option>
            <option value="Matematicas">Matematicas</option>
            <option value="E.F.">E.F.</option>
        </select><br>
        <label for="opcion-1">
            <input type="checkbox" name="fruta[]" id="opcion-1" value="manzana">
            Manzana
        </label>
        <label for="opcion-2">
            <input type="checkbox" name="fruta[]" id="opcion-2" value="naranja">
            Naranja
        </label>
        <label for="opcion-3">
            <input type="checkbox" name="fruta[]" id="opcion-3" value="melon">
            Melon
        </label>
        <label for="opcion-4">
            <input type="checkbox" name="fruta[]" id="opcion-4" value="sandia">
            Sandia
        </label>
        <br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>