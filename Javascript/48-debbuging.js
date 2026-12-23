/*
===============================================================================
            MÓDULO: DEPURACIÓN (DEBUGGING)
===============================================================================
*/

// --- 1. DEPURACIÓN CON CONSOLE (El método rápido) ---
/* 
   Uso: Útil para inspecciones rápidas. 
   Ventaja: No requiere configurar nada. 
   Desventaja: Ensucia el código y no detiene la ejecución.
*/

function sumar(a, b) {
    // Imprimimos valores y tipos para detectar errores de lógica (como sumar un string)
    console.log(`Debug -> a: ${a} (Tipo: ${typeof a})`);
    console.log(`Debug -> b: ${b} (Tipo: ${typeof b})`);
    
    // Si a es 3 y b es "5", el resultado será "35" por concatenación.
    return a + b;
}

console.log("Resultado suma:", sumar(3, "5")); 

// --- 2. EL DEPURADOR DEL NAVEGADOR (Professional Debugging) ---
/* 
   Uso: Se accede en Chrome/Edge pulsando F12 -> pestaña 'Sources' (Fuentes).
   Conceptos Clave:
   - Breakpoints (Puntos de interrupción): Pausan el código en una línea específica.
   - Watch (Observar): Te permite seguir el valor de una variable en tiempo real.
   - Call Stack: Te dice qué funciones llamaron a qué funciones para llegar ahí.
*/

function dividir(a, b) {
    // La palabra reservada 'debugger' actúa como un breakpoint automático.
    // Si tienes la consola abierta, el navegador pausará la ejecución AQUÍ.
    debugger; 

    if (b === 0) {
        throw new Error("No se puede dividir por cero");
    }
    return a / b;
}

// console.log(dividir(10, 2)); // Ejecuta esto con la consola abierta para ver la magia.

// --- 3. CONSOLE AVANZADO ---
/* Uso: Formatear la información para que sea legible en objetos grandes. */

const usuarios = [
    { id: 1, nombre: "Brais", rol: "Admin" },
    { id: 2, nombre: "Moure", rol: "User" }
];

console.table(usuarios); // Crea una tabla visual en la consola.
console.warn("Esto es una advertencia"); // Aparece en amarillo.
console.error("Esto es un error crítico"); // Aparece en rojo con traza de error.

// --- 4. MANEJO DE EXCEPCIONES (Try/Catch) ---
/* Uso: Evitar que la aplicación se rompa (crash) cuando ocurre un error esperado. */

try {
    const resultado = dividir(10, 0);
    console.log(resultado);
} catch (error) {
    // Capturamos el error y mostramos un mensaje amigable en lugar de romper la app
    console.error("Capturado en el catch:", error.message);
} finally {
    console.log("Este bloque siempre se ejecuta, haya error o no (limpieza de recursos).");
}