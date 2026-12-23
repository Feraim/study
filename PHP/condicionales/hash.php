<?php
/* La función criptográfica hash - es un algoritmo matemático que transforma 
cualquier bloque arbitrario en una nueva serie de caracteres dcon una longitud fisica.
Independientemente de la longitud de los datos de entrada, el valor hash de salida 
siempre tendrá la misma longitud.  

*/
$clave="AbCd1234";
$claves="AbCd123";
//Ya no se usan
echo md5($clave)."<br>";//Antes se usaba esta funcion
echo sha1($clave)."<br>";//Antes se usaba esta funcion

echo hash("md5",$clave)."<br>";

//Con esta función podremos ver los algoritmos que soporta
//Vamos a probar 
foreach(hash_algos() as $algoritmos){
    echo $algoritmos." - ".hash($algoritmos,$clave)."<br>"
;}

//password_hash: lo que hacemos es que creamos un hash diferente y no uno fijo 
echo password_hash($clave, PASSWORD_DEFAULT)."<br>";
//Comprobemos si coinciden, creamos una varible dónde metemos el hash obtenido
$hash=password_hash($clave,PASSWORD_DEFAULT);
//Con la función password_verify, le pasamos como parametro el hash y la contraseña
//podemos ver 1 si coinciden,2 sino.... 
echo password_verify($clave, $hash)."<br>";

//Podemos verlo de la siguiente manera
if(password_verify($clave, $hash)===true){
    echo "Puede acceder<br>";
}else{
    echo "No puede acceder<br>";
}

//PASSWORD_DEFAULT es siempre la más recomendada
?>