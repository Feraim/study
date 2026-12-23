/*
Clases 29 a 37 - Objetos y clases avanzados
Patrones de diseño y conceptos de ingeniería de software en JS
*/

// --- CLASES BÁSICAS ---
class Person {
    constructor(name, age) {
        this.name = name
        this.age = age
    }

    greet() {
        console.log(`Hola, soy ${this.name}`)
    }
}

// --- 1. ABSTRACCIÓN ---
// Uso: Para crear "modelos" que no deben usarse directamente, sino servir de base.
// Evita que alguien cree un "Animal" genérico sin especie.
class Animal {
    constructor(name) {
        if (new.target === Animal) {
            // Lanzamos error para evitar la instanciación directa
            throw new Error("No se puede instanciar una clase abstracta")
        }
        this.name = name
    }

    makeSound() {
        // Obliga a las subclases a definir su propio sonido
        throw new Error("Este método tiene que ser implementado por la subclase")
    }
}

// --- 2. POLIMORFISMO ---
// Uso: Permite que diferentes clases (Cat, Dog) respondan al mismo método (makeSound) de formas distintas.
class Cat extends Animal {
    makeSound() { console.log("Miau!") }
}

class Dog extends Animal {
    makeSound() { console.log("Guau!") }
}

// --- 3. MIXINS ---
// Uso: Para compartir funciones entre clases que no tienen una relación de herencia directa.
// Ejemplo: Tanto un Pájaro como un Dragón vuelan, pero no son el mismo tipo de animal.
const FlyMixin = {
    fly() { console.log(`${this.name} está volando`) }
}

class Bird extends Animal { }
class Dragon extends Animal { }

// Copiamos el comportamiento al prototipo de las clases
Object.assign(Bird.prototype, FlyMixin)
Object.assign(Dragon.prototype, FlyMixin)

// --- 4. PATRÓN SINGLETON ---
// Uso: Para asegurar que una clase SOLO tenga una instancia en toda la aplicación.
// Muy común en: Conexiones a bases de datos o estados globales de sesión.
class Session {
    constructor(name) {
        if (Session.instance) {
            return Session.instance // Si ya existe una sesión, devuelve la original
        }
        this.name = name
        Session.instance = this // Guarda la instancia única
    }
}

// --- 5. SYMBOL ---
// Uso: Crear propiedades "ocultas" o privadas que no aparecen fácilmente al iterar.
// Evita colisiones de nombres accidentales.
const ID = Symbol("id")

class User {
    constructor(name) {
        this.name = name
        this[ID] = Math.random() // ID es único e "invisible" para el acceso normal user.ID
    }
    getId() { return this[ID] }
}

// --- 6. PROXY ---
// Uso: Actúa como un "guardaespaldas" de un objeto. Intercepta lecturas (get) y escrituras (set).
// Ideal para: Validación automática de datos y logs de acceso.
const proxy = {
    get(target, property) {
        console.log(`Se accede a la propiedad ${property}`)
        return target[property]
    },
    set(target, property, value) {
        // Validación de lógica de negocio en tiempo real
        if (property === "balance" && value < 0) {
            throw new Error("El saldo no puede ser negativo")
        }
        target[property] = value
    }
}

class BankAccount {
    constructor(balance) { this.balance = balance }
}

// Creamos la cuenta envuelta en el Proxy
const account = new Proxy(new BankAccount(100), proxy)/*
===============================================================================
            COMPENDIO MAESTRO DE JAVASCRIPT: DE ZERO A SENIOR
===============================================================================
Este archivo unificado cubre los pilares fundamentales del desarrollo moderno:
1. Funciones Avanzadas (Programación Funcional)
2. Estructuras de Datos (Arrays, Sets, Maps)
3. POO: Prototipos, Herencia y Patrones de Diseño
4. Asincronía y Flujo de Datos (APIs)
5. Interacción con el Navegador (DOM)
===============================================================================
*/

// ============================================================================
// BLOQUE 1: FUNCIONES AVANZADAS Y SCOPE
// ============================================================================

// Ciudadanos de primera clase: Funciones como variables
const saludar = (nombre) => console.log(`Hola, ${nombre}`);

// Closure: Variable 'contador' encapsulada (privada)
function crearContador() {
    let contador = 0; 
    return () => {
        contador++;
        console.log(`Contador actual: ${contador}`);
    };
}
const miContador = crearContador();

// Currying: Funciones parciales configurables
const sumaCurry = a => b => c => a + b + c;
const sumaCinco = sumaCurry(2)(3); // Fija los dos primeros valores

// Recursividad: Para estructuras repetitivas (Factoriales, Árboles)
const calcularFactorial = (n) => (n <= 1 ? 1 : n * calcularFactorial(n - 1));

// ============================================================================
// BLOQUE 2: ESTRUCTURAS DE DATOS (ARRAYS, SETS, MAPS)
// ============================================================================

const numeros = [1, 2, 3, 4, 5, 5, 6];

// Métodos Funcionales (Inmutabilidad)
const dobles = numeros.map(n => n * 2);           // Transformar
const pares = numeros.filter(n => n % 2 === 0);   // Filtrar
const sumaTotal = numeros.reduce((a, b) => a + b, 0); // Acumular

// Sets: Eliminación automática de duplicados
const valoresUnicos = [...new Set(numeros)]; // [1, 2, 3, 4, 5, 6]

// Maps: Diccionarios eficientes clave-valor
const cache = new Map();
cache.set("usuario_1", { nombre: "Brais", rol: "Admin" });

// ============================================================================
// BLOQUE 3: OBJETOS, CLASES Y PATRONES (INGENIERÍA)
// ============================================================================

// --- ABSTRACCIÓN Y HERENCIA ---
class Animal {
    constructor(nombre) {
        if (new.target === Animal) throw new Error("Clase abstracta");
        this.nombre = nombre;
    }
    hacerSonido() { throw new Error("Método no implementado"); }
}

class Gato extends Animal {
    hacerSonido() { console.log("¡Miau!"); }
}

// --- PATRÓN SINGLETON (Instancia única) ---
class BaseDeDatos {
    constructor() {
        if (BaseDeDatos.instance) return BaseDeDatos.instance;
        this.conexion = "Conectado a DB";
        BaseDeDatos.instance = this;
    }
}

// --- PROXY (El Guardaespaldas) ---
const cuentaBancaria = new Proxy({ saldo: 100 }, {
    set(target, propiedad, valor) {
        if (propiedad === "saldo" && valor < 0) throw new Error("Fondos insuficientes");
        target[propiedad] = valor;
        return true;
    }
});

// --- SYMBOL (Identificadores únicos/ocultos) ---
const CLAVE_INTERNA = Symbol("key");
const objetoSeguro = { [CLAVE_INTERNA]: "12345-ABC" };

// ============================================================================
// BLOQUE 4: ASINCRONÍA Y APIS (FETCH)
// ============================================================================

// Simulación de tiempo de espera
const esperar = (ms) => new Promise(resolve => setTimeout(resolve, ms));

// Consumo de API con manejo de errores avanzado
async function obtenerDatosPokemon(nombre) {
    try {
        console.log(`Buscando a ${nombre}...`);
        const respuesta = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);
        
        if (!respuesta.ok) throw new Error(`HTTP Error: ${respuesta.status}`);
        
        const datos = await respuesta.json();
        console.log(`Nombre: ${datos.name}, ID: ${datos.id}`);
        
    } catch (error) {
        console.error("Error en la petición:", error.message);
    }
}

// ============================================================================
// BLOQUE 5: MANIPULACIÓN DEL DOM (SOLO NAVEGADOR)
// ============================================================================

/*  */

if (typeof document !== 'undefined') {
    document.addEventListener("DOMContentLoaded", () => {
        const principal = document.querySelector("#app");
        const btnAccion = document.querySelector("#btn-magia");

        if (btnAccion) {
            btnAccion.addEventListener("click", () => {
                // Crear y añadir elementos dinámicamente
                const parrafo = document.createElement("p");
                parrafo.textContent = "¡Elemento creado desde JavaScript!";
                parrafo.classList.add("texto-animado");
                
                document.body.appendChild(parrafo);
                console.log("DOM manipulado con éxito");
            });
        }
    });
}

// ============================================================================
// EJECUCIÓN DE PRUEBA
// ============================================================================

console.log("--- INICIANDO PRUEBAS ---");
console.log(`Factorial de 5: ${calcularFactorial(5)}`);
miContador(); // 1
miContador(); // 2

const miGato = new Gato("Salem");
miGato.hacerSonido();

const db1 = new BaseDeDatos();
const db2 = new BaseDeDatos();
console.log(`¿Es la misma DB?: ${db1 === db2}`); // true

obtenerDatosPokemon("pikachu");