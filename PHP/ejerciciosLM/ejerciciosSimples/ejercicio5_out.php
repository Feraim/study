<?php
// 1. Identificamos la sesión (si le pusimos nombre)
    session_name("LOGIN"); 

    // 2. Traemos la sesión actual del servidor
    session_start(); 

    // 3. Vaciamos las variables (como $_SESSION["Nombre"])
    session_unset(); 

    // 4. Eliminamos el archivo de sesión del servidor por completo
    session_destroy();
header("Location:ejercicio5.php");