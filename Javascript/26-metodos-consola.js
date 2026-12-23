/*
Clase 42 - Console
Vídeo: https://youtu.be/1glVfFxj8a4?t=20444
*/

// Console => todas las utilidades
// Sirve para trazar con la consola, para aplicación no sirve de mucho, es más para el programador
// log

console.log("¡Hola, JavaScript!")

// error
//Se use para mostrar los mensajes de errores, el mensaje se verá en rojo
console.error("Este es un mensaje de error.")
console.error("Error al conectarse a la base de datos: ", new Error("Conexión fallida."))
//Le paso un mensjae de error, nos mostrará todo el error

// warn
//Se verá en color amarillo al ser de advertencia
console.warn("Este es un mensaje de advertencia.")

// info
//No es genérico ya que solo muestra información
console.info("Este es un mensaje de información adicional.")

// table
// muestra una tabla pasándole todos los parámetros
let data = [
    ["Brais", 37],
    ["Sara", 21]
]

console.table(data)

data = [
    { name: "Brais", age: 37 },
    { name: "Sara", age: 21 }
    //Al usar una clave para el valor le damos un nombre a la columna
]

console.table(data)

// group
//esta formado por group-groupend
console.group("Usuario:")
console.log("Nombre: Brais")
console.log("Edad: 37")
console.groupEnd()
//Para cerra el grupo se usa groupEnd()

// time
//Mide el tiempo de ejecución del código
//Tmabién se cierra con timeEnd(), sin eso no lo muestra
console.time("Tiempo de ejecución 2")

for (let i = 0; i < 10000; i++) {

}

console.time("Tiempo de ejecución 1")

for (let i = 0; i < 10000; i++) {

}

console.timeEnd("Tiempo de ejecución 2")

for (let i = 0; i < 10000; i++) {

}

console.timeEnd("Tiempo de ejecución 1")

// assert
//muestra un mensaje de error si lo que evalua es falso siguiendo un criterio, se suele uisar para testing
let age = 17
console.assert(age >= 18, "El usuario debe ser mayor de edad.")

// count
//Se miden por ejemplo un click
console.count("Click")
console.count("Click")
console.count("Click")
console.countReset("Click")
console.count("Click")

// trace
//Manera de rastrear la ejecución del código de la pila de ejecución
function funcA() {
    funcB()
}

function funcB() {
    console.trace("Seguimiento de la ejecución.")
}

funcA()

// clear
//Limpia toda la consola
// console.clear()