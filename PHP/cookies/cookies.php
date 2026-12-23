<?php
/* Mecanismo por el que se almcenan datos en el navegador para identificar 
a los usuarios que vuelvan al sitio web. Osea pequeños archivos donde almacenamos datos.
Se almacenanen el navegador cliente.
Se deben crear antes de DOCTYPE, han de ser generadas antes de que el navegador precese el HTML
Ejemplo de uso de cookies: preferencia de idioma, seguimiento de anuncios. etc...

CREAR COOKIE:
setcookie(
"nombre", Nombre de la cookie
"valor",
expiración(fech_exp), para eso usamos "time()+s*m*h*d" -> time(): equivale a la fecha de hoy y ahora 
"dir",(el directorio dónde se encuentra), donde estará disponible la cookie -> "ruta"
dominio, (dominio donde vaa  estar la cookie) -> dominio.com
secure(la cookie se creara cuando la conexion sea segura), recibe valor booleano -> true(seguro), false(no seguro)
httponly(Definimos si la cookie podrá ser leída por el protocolo http, recibe valor booleano -> true(https), false(http)

Con los dos primeros parámetros bastarían

*/
setcookie("Idioma", "es", time()+60*60*24*30, "/","localhost",false,false);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1><?php echo  $_COOKIE['Idioma']."<br>";  
    //vamos a mostrar el valor de la cookie
    // Para ello usamos una variable global $_COOKIE['nombre_de_la_cookie'] 
    ?></h1>
</body>
</html>