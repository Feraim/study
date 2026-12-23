/*
Clase 44 - Módulos: Importación
Vídeo: https://youtu.be/1glVfFxj8a4?t=21480
*/

// --- IMPORTACIÓN DE MÓDULOS ---

// 1. Importación nombrada (Destructuring):
// Usamos { } para extraer exactamente lo que queremos del archivo.
// Los nombres deben coincidir exactamente con los que se usaron en el 'export'.
import { add, PI, name, Circle } from "./28-export-modules.js"

// 2. Importación por defecto:
// No usamos { }. Al ser el export default, podemos ponerle el nombre que queramos.
// Aquí 'defaultImport' representa a la función 'substract' del otro archivo.
import defaultImport from "./28-export-modules.js"

// --- USO DE FUNCIONES ---

// Ejecutamos la función 'add' que importamos. 
// El código vive en el otro archivo, pero el resultado se muestra aquí.
console.log(add(5, 10)) // Resultado: 15

// --- USO DE PROPIEDADES ---

// Accedemos a la constante y a la variable importadas.
console.log(PI)   // Muestra: 3.1416
console.log(name) // Muestra: "MoureDev"

// --- USO DE CLASES ---

// Instanciamos la clase 'Circle'. Es como si la clase estuviera escrita en este archivo.
let circle = new Circle(10) 

console.log(circle.radius)             // Acceso a la propiedad: 10
console.log(circle.area().toFixed(2))      // Llamada al método área (con 2 decimales)
console.log(circle.perimeter().toFixed(2)) // Llamada al método perímetro (con 2 decimales)

// --- USO DE LA IMPORTACIÓN POR DEFECTO ---

// Llamamos a 'defaultImport' como una función normal.
// Recordamos que en el origen esto es la función 'substract'.
console.log(defaultImport(5, 10)) // Resultado: -5

/* 
EJEMPLO DE CLASE POR DEFECTO:
Si el default fuera una clase en lugar de una función, se usaría así:
let myClass = new defaultImport()
myClass.func()
*/

// --- PROYECTO MODULAR (Rutas) ---

// Las rutas pueden incluir carpetas. 
// El './' indica que buscamos desde la carpeta actual.
// import { MyImport } from "./directory/file.js"