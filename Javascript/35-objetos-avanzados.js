/*
===============================================================================
            CURSO COMPLETO: JAVASCRIPT AVANZADO (FULL STACK GUIDE)
===============================================================================
Este archivo contiene:
1. Funciones y Programación Funcional
2. Estructuras de Datos (Arrays, Sets, Maps)
3. Objetos, Prototipos y Clases (POO)
4. Asincronía y Event Loop
5. Consumo de APIs (Fetch)
6. Manipulación del DOM
===============================================================================
*/

// --- 1. FUNCIONES AVANZADAS ---
/* Uso: Base de la lógica reutilizable y el encapsulamiento. */

// Closure: Una función que "recuerda" su entorno. Útil para privacidad.
function crearContador() {
    let cuenta = 0; // Variable privada
    return () => {
        cuenta++;
        console.log(`Valor actual: ${cuenta}`);
    };
}
const miContador = crearContador();

// Currying: Divide una función de N argumentos en funciones de 1 argumento.
const sumarCurry = a => b => c => a + b + c;

// Parámetros Rest: Agrupa argumentos infinitos en un array.
const sumarTodo = (...numeros) => numeros.reduce((a, b) => a + b, 0);


// --- 2. ESTRUCTURAS DE DATOS (ARRAYS, SETS, MAPS) ---
/* Uso: Limpieza, filtrado y organización eficiente de la información. */

const datos = [1, 2, 2, 3, 4, 4, 5];

// Métodos funcionales (Inmutabilidad)
const duplicados = datos.map(n => n * 2); // Transforma: [2, 4, 4...]
const soloPares = datos.filter(n => n % 2 === 0); // Filtra: [2, 2, 4, 4]

// Sets: Elimina duplicados automáticamente.
const sinRepetidos = [...new Set(datos)]; // [1, 2, 3, 4, 5]

// Maps: Diccionarios clave-valor con mejor rendimiento que objetos planos.
const configuracion = new Map();
configuracion.set("tema", "oscuro");


// --- 3. OBJETOS Y CLASES (POO AVANZADA) ---
/* Uso: Modelado de entidades y arquitectura de software. */

// Herencia Prototipal (El ADN de JS)
const prototipoAnimal = {
    comer() { console.log(`${this.nombre} está comiendo.`); }
};
const perro = Object.create(prototipoAnimal);
perro.nombre = "Firulais";

// Clases Modernas y Polimorfismo
class Usuario {
    constructor(nombre) { this.nombre = nombre; }
    saludar() { console.log(`Hola, soy ${this.nombre}`); }
}

class Admin extends Usuario {
    saludar() { console.log(`ADMIN: Acceso total para ${this.nombre}`); }
}

// Proxy: Intercepta operaciones sobre objetos (Validación).
const validador = new Proxy({ edad: 0 }, {
    set(target, prop, value) {
        if (prop === "edad" && value < 0) throw Error("Edad no válida");
        target[prop] = value;
        return true;
    }
});


// --- 4. ASINCRONÍA Y PROMESAS ---
/* Uso: Tareas que no deben bloquear la web (peticiones, tiempos). */

const simularCarga = () => new Promise(resolve => setTimeout(resolve, 2000));

async function ejecutarProceso() {
    try {
        console.log("Cargando datos...");
        await simularCarga(); // Espera sin congelar el navegador
        console.log("Datos listos.");
    } catch (err) {
        console.error("Fallo en la carga:", err);
    }
}


// --- 5. CONSUMO DE APIS (FETCH/REST) ---
/* Uso: Conectar con servidores externos. */

async function obtenerPokemon(id) {
    try {
        const res = await fetch(`https://pokeapi.co/api/v2/pokemon/${id}`);
        if (!res.ok) throw Error("Recurso no encontrado"); // Manejo de errores manual
        const pokemon = await res.json(); // Convertir texto JSON a objeto JS
        console.log(`Pokemon encontrado: ${pokemon.name}`);
    } catch (e) {
        console.log("Error de API:", e.message);
    }
}


// --- 6. MANIPULACIÓN DEL DOM (INTERFAZ) ---
/* Uso: Hacer que el HTML reaccione al código. */

// Este bloque se ejecuta solo si hay un entorno de navegador
if (typeof document !== 'undefined') {
    document.addEventListener("DOMContentLoaded", () => {
        const titulo = document.querySelector("h1");
        const boton = document.querySelector("#btn-accion");

        if (boton) {
            boton.addEventListener("click", () => {
                titulo.textContent = "¡JavaScript en Acción!";
                titulo.style.color = "blue";
                
                // Creación dinámica
                const nuevoItem = document.createElement("li");
                nuevoItem.textContent = "Nueva tarea añadida";
                document.querySelector("ul").appendChild(nuevoItem);
            });
        }
    });
}

// --- EJECUCIONES DE PRUEBA ---
console.log("--- TEST DE LÓGICA ---");
miContador(); // 1
miContador(); // 2
console.log(`Suma total: ${sumarTodo(10, 20, 30)}`);
ejecutarProceso();
obtenerPokemon(25); // Pikachu