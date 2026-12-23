<?php
/*
1. Procesamiento de Pedidos (Métodos GET y POST)

Objetivo: Comprender la diferencia entre enviar datos de forma visible u oculta.
    - Descripción: Crea un formulario de "Pedido de Comida" que solicite el nombre del cliente, 
    el plato y la cantidad.

Lógica:
    - Envía los datos usando el método POST.
    - En el archivo que recibe los datos, usa isset() para verificar que la información fue enviada.
    - Calcula el total multiplicando la cantidad por un precio fijo y muestra un mensaje de confirmación 
    personalizado usando interpolación de variables.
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
    <form action="platos.php" method="post">
    <label>Nombre cliente <input type="text" name="nombre"></label><br>
    <label>Platos<select name="platos">
    <option value="arroz" name="platos" selected>arroz</option>
    <option value="tomate" name="platos">tomate</option>
    <option value="ensalada" name="platos">ensalada</option>
    </select>
    </label><br>
    <label>Cantidad <input type="number" name="cantidad"></label><br>
    <input type="submit" value="Enviar">
    </form>
</body>
</html>