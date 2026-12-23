<?php
/*
3. Registro con Validación Estricta (Expresiones Regulares)

Objetivo: Asegurar que los datos del formulario cumplan con formatos específicos.

Descripción: Crea un formulario de registro de usuario con campos para: nombre de usuario, 
correo electrónico y número de teléfono.

Lógica:
    - Utiliza preg_match para validar que el nombre de usuario solo contenga letras y números, 
    y que el teléfono tenga el formato correcto de tu país.
    - Si los datos no son válidos, utiliza la función header para redireccionar al usuario de 
    vuelta al formulario con un mensaje de error.
    - Si son válidos, encripta la contraseña (en caso de haber pedido una) usando un hash antes 
    de mostrar un mensaje de "Registro Exitoso".
*/


?>