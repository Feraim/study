<?php
//Las funciones predefinidas que vamos a usar se suelen usar en varibles
//$variable=funcion(variable);
//$variable=variable.funcion();
//Depende de la funcion alante o atrás. Usaremos echo para más comodidad
$cadena="Hola mundo";
echo strtolower($cadena)."<br>";//Convertimos todas las letras en minusculas
echo strtoUpper($cadena)."<br>";//Convertimos todas las letras en mayúsculas
echo ucfirst($cadena)."<br>";//Convertimos la primera letra en mayuscula
echo ucwords($cadena)."<br>";//Convertimos la primera letra de cada palabra en mayúscula
echo strlen($cadena)."<br>";//Contamos los caracteres contando los espacios
echo str_word_count($cadena)."<br>";//Contamos las palabras 
/*
trim() Quitar espacios sobrantes.
stripslashes() Quitar barras invertidas.
htmlspecialchars() Proteger contra inyecciones HTML.
ctype_alpha() Comprobar que una cadena contiene solo letras.
preg_match() Validar el formato del DNI mediante una expresión regular.
filter_var() Validar correos electrónicos.
is_numeric() Comprobar que un valor contiene solo números.
strlen() /
mb_strlen() Comprobar longitud de cadenas.
substr() Extraer partes de una cadena (por ejemplo, la letra del DNI o el primer
número del teléfono).
$_POST Recoger los datos enviados por el formulario.
?? (fusión de null) Asignar un valor por defecto si una variable no está definida.
?: (operador ternario) Simplificar condiciones al mostrar valores
*/
/*ya solucioné el problema del acento, que agrega un caracter mas o una palabra 
mas....... $longitud2=mb_strlen($cadena_texto, "UTF-8");  para la longitud y 
$palabras = str_word_count($cadena_texto, 0, "áéíóú"); para la cantidad de palabras*/
?>