<?php
/*ELIMINAR COOKIE:
Cogemos la cookie de la pagina pasada, deberemos pasarle una fecha que ya ha expirado
El parámetro de la fecha de expiracion tendra que ver, deberemos definirlo con un -
*/
setcookie("Idioma", "es", time()-60, "/","localhost",false,true); 
//Le decimos que cuando creemos la cookie ya estará eliminada
?>