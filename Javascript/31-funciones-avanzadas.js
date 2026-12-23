/*
Clases 2 a 11 - Funciones avanzadas
Conceptos de Programación Funcional y Scope
*/

// --- CIUDADANOS DE PRIMERA CLASE (First-class citizens) ---

// Se asigna una función anónima a una constante 'greet'
const greet = function (name) {
    console.log(`Hola, ${name}`) // Imprime un saludo usando el parámetro 'name'
}

greet("Brais") // Llamada directa a la función guardada en la constante

// 'processGreeting' es una función de orden superior porque recibe otra función como parámetro
function processGreeting(greetFunction, name) {
    greetFunction(name) // Ejecuta la función recibida pasando el segundo parámetro
}

// Esta función demuestra que una función puede ser el valor de retorno de otra
function returnGreeting() {
    return greet // Retorna la referencia de la función 'greet'
}

processGreeting(greet, "MoureDev") // Se pasa la función 'greet' como si fuera un objeto/variable

// --- ARROW FUNCTIONS AVANZADAS ---

// Función de flecha con retorno implícito (sin llaves ni palabra 'return')
const multiply = (a, b) => a * b 

// Objeto para demostrar el comportamiento del contexto 'this'
const handler = {
    name: "Brais",
    // Función tradicional: crea su propio contexto 'this' (apunta al objeto 'handler')
    greeting: function () {
        console.log(`Hola, ${this.name}`) 
    },
    // Arrow function: no tiene 'this', usa el del contexto donde se definió (lexical this)
    arrowGreeting: () => {
        console.log(`Hola, ${this.name}`) // Aquí 'this.name' suele ser undefined en el global
    }
}

handler.greeting()
handler.arrowGreeting()

// --- IIFE (Expresión de Función Invocada Inmediatamente) ---

// Función anónima envuelta en paréntesis que se autoejecuta al final con '();'
/*(function () {
    console.log("IIFE clásico")
})();

(() => {
    console.log("IIFE con arrow function")
})();*/


// --- PARÁMETROS REST (...) ---

// El operador '...' agrupa una lista indefinida de argumentos en un array llamado 'numbers'
// Osea que los datos que introduzcamos lo va a meter en un array como parámetro
function sum(...numbers) {
    let result = 0
    // Itera sobre el array creado por el operador Rest
    for (let number of numbers) {
        result += number
    }
    return result
}
console.log(sum(2,2))
// --- OPERADOR SPREAD (...) ---
//Espandir los elementos de un array
const numbers = [1, 2, 3] // Array base

// 'sumWithSpread' espera tres parámetros individuales: a, b y c
function sumWithSpread(a, b, c) {
    return a + b + c
}
// '...numbers' expande el array [1, 2, 3] en tres argumentos separados: 1, 2, 3
console.log(sumWithSpread(...numbers)) 

// --- CLOSURES (Clausuras) ---

function createCounter() {
    let counter = 0 // Variable local que queda "atrapada" por la función hija
    return function () {       
        counter++ // Modifica la variable del scope superior (padre)
        console.log(`Contador: ${counter}`)
    }
}

let counter=createCounter()
counter()
counter()

// --- RECURSIVIDAD ---
//Funcion que se llama a si misma
function factorial(n) {
    // Condición de salida (Caso base) para evitar el desbordamiento de pila
    if (n <= 1) return 1 
    // La función se llama a sí misma con un valor menor
    return n * factorial(n - 1)
}

// --- FUNCIONES PARCIALES ---
//Idea de dividir una funcion de varios parametros en funciones pequeñas 
function partialSum(a) {
    // Retorna una función que ya conoce el valor de 'a' gracias al closure
    return function (b, c) {
        return sum(a, b, c) // 'sum' es la función definida anteriormente
    }
}
const sumWith = partialSum(4)
console.log(sumWith(2, 3))
console.log(sumWith(1, 2))


// --- CURRYING ---

// Técnica que transforma una función de múltiples argumentos en una cadena de funciones unarias
function currySum(a) {
    return function (b) {
        return function (c) {
            return function (d) {
                return sum(a, b, c, d) // Se ejecuta cuando se reciben todos los niveles
            }
        }
    }
}

let sumC=currySum(3)(6)(2)
console.log(sumC(9))
// --- CALLBACKS ---
// A una funcion le pasamos otra funcion como argumento
// 'processData' recibe datos y una función de "retorno" para avisar cuando termine
function processData(data, callback) {
    const result = sum(...data) // Procesa los datos
    callback(result) // Entrega el resultado a la función de callback
}

function processResult(result) {
    console.log(`Resultado: ${result}`)
}

function processResult2(result) {
    console.log(`Mi resultado es: ${result}`)
}


// Se envía 'processResult' para que sea ejecutada dentro de 'processData'
processData([1, 2, 3], processResult)
processData([1, 2, 3], processResult2)
processData([1, 2, 3], (result) => {
    console.log(`Mi resultado en la arrow function es: ${result}`)
})