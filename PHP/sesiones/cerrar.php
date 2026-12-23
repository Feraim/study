<?php
//Eliminar datos de una sesión
session_name("LOGIN");
session_start();

session_destroy(); 
//Elimina o destruya la información registrada en una sesión, variables, identeficadores etc..

//session_unset(); -> Elimina solo las variables de sesión


?>