/*
Clase 44 - Módulos
Vídeo: https://youtu.be/1glVfFxj8a4?t=21480
*/

// --- EXPORTACIÓN DE MÓDULOS ---
// Los módulos permiten dividir el código en archivos para que sea reutilizable y organizado.

// 1. EXPORTACIÓN NOMBRADA DE FUNCIONES
// Uso: Se usa cuando quieres ofrecer varias herramientas matemáticas en un mismo archivo.
export function add(a, b) {
    return a + b
}

// Este log se ejecutará automáticamente cuando cualquier archivo importe este módulo.
console.log(add(5, 10))

// 2. EXPORTACIÓN NOMBRADA DE PROPIEDADES (Constantes y Variables)
// Uso: Para compartir valores globales o configuraciones (ej: una URL de API o una constante física).
export const PI = 3.1416        // Constante: Su valor no cambiará.
export let name = "MoureDev"    // Variable: Puede ser modificada por el módulo que la exporta.

// 3. EXPORTACIÓN DE CLASES
// Uso: Ideal para Programación Orientada a Objetos. Permite crear "plantillas" de objetos en otros archivos.
export class Circle {

    constructor(radius) {
        this.radius = radius // Propiedad que define cada instancia de círculo
    }

    // Método para calcular el área. Math.PI es más preciso que nuestra constante manual.
    area() {
        return Math.PI * Math.pow(this.radius, 2)
    }

    // Método para calcular el perímetro (longitud de la circunferencia).
    perimeter() {
        return 2 * Math.PI * this.radius
    }

}

// 4. EXPORTACIÓN POR DEFECTO (Default Export)
// Uso: Se usa cuando el archivo tiene una función o clase "estrella" que representa al archivo.
// Regla: Solo puede existir un "export default" por cada archivo .js
export default function substract(a, b) {
    return a - b
}

/*
POSIBLES USOS DE ESTE CÓDIGO:

- Mantenimiento: Si el cálculo del área del círculo cambia, solo lo corriges aquí 
  y se actualiza en toda tu aplicación automáticamente.
- Colaboración: Un programador puede trabajar en este archivo de "Lógica" 
  mientras otro trabaja en la "Interfaz" que importa estas funciones.
- Testeo: Es mucho más fácil probar funciones pequeñas y aisladas que un 
  archivo gigante de miles de líneas.
*/

// NOTA SOBRE CLASES POR DEFECTO:
// Si quisieras que el recurso principal fuera una clase, usarías:
// export default class MyClass { ... } 
// Pero recuerda: o exportas la función 'substract' o la clase 'MyClass' como default, no ambas.