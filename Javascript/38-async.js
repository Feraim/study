/*
===============================================================================
            MÓDULO: ASINCRONÍA Y EL EVENT LOOP
===============================================================================
*/

// --- 1. EL EVENT LOOP (Concepto Interno) ---
/* 
   JavaScript es Single Threaded (un solo hilo). Para gestionar tareas pesadas,
   usa el Event Loop que coordina tres áreas:
   1. Call Stack: Donde se ejecuta el código actual.
   2. Web APIs: Donde se envían las tareas largas (temporizadores, peticiones HTTP).
   3. Callback/Microtask Queue: Donde esperan las tareas terminadas para volver al Stack.
*/



// --- 2. CÓDIGO BLOQUEANTE (Síncrono) ---
// Línea: El bucle 'for' mantiene ocupado el Call Stack, impidiendo cualquier otra acción.
console.log("Inicio Síncrono");
for (let i = 0; i < 1e8; i++) { } 
console.log("Fin Síncrono");

// --- 3. CALLBACKS Y EL "CALLBACK HELL" ---
// Uso: Pasar una función como argumento para que se ejecute al terminar una tarea.
// Problema: Cuando anidas muchos callbacks, el código crece hacia la derecha (Pirámide).

function paso1(callback) {
    setTimeout(() => {
        console.log("Paso 1 listo");
        callback();
    }, 1000);
}

// Ejemplo de Callback Hell:
paso1(() => {
    console.log("Ejecutando lógica tras paso 1...");
    // paso2(() => { ... paso3(() => { ... }) })
});

// --- 4. PROMESAS (La evolución) ---
/* 
   Uso: Un objeto que representa el éxito o fracaso futuro de una operación.
   Estados: Pending (Pendiente), Fulfilled (Resuelta), Rejected (Rechazada).
*/



const miPromesa = new Promise((resolve, reject) => {
    const exito = true;
    setTimeout(() => {
        if (exito) resolve("✅ Datos recibidos");
        else reject("❌ Error en el servidor");
    }, 2000);
});

miPromesa
    .then(resultado => console.log(resultado)) // Maneja el resolve
    .catch(error => console.error(error))      // Maneja el reject
    .finally(() => console.log("Proceso terminado")); // Se ejecuta siempre

// --- 5. ASYNC / AWAIT (Modernidad y Legibilidad) ---
/* 
   Uso: Es "azúcar sintáctico" sobre las promesas. Permite escribir código 
   asíncrono con una estructura que parece síncrona (secuencial).
*/

const delay = (ms) => new Promise(res => setTimeout(res, ms));

async function realizarTareaCompleja() {
    try {
        console.log("Iniciando proceso asíncrono...");
        
        // 'await' pausa la ejecución de esta función hasta que la promesa se cumpla
        await delay(2000); 
        console.log("Paso A completado");
        
        await delay(1000);
        console.log("Paso B completado");
        
    } catch (err) {
        // En Async/Await, los errores se manejan con el try/catch tradicional
        console.error("Hubo un fallo:", err);
    }
}

ejecutarTodo();

async function ejecutarTodo() {
    await realizarTareaCompleja();
    console.log("--- Fin de todas las pruebas de asincronía ---");
}