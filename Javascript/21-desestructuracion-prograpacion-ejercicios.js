/*
Clase 36 - Ejercicios: Desestructuración y propagación
Vídeo: https://youtu.be/1glVfFxj8a4?t=16802
*/

// 1. Usa desestructuración para extraer los dos primeros elementos de un array 
let numeros=[2,5]

let[numero1,numero2]=numeros
console.log(numero1);
console.log(numero2);

// 2. Usa desestructuración en un array y asigna un valor predeterminado a una variable
let[numero3,numero4,numero5=5]=numeros
console.log(numero5)
// 3. Usa desestructuración para extraer dos propiedades de un objeto
let persona={
nombre:'Raul',
apellidos:'Gomez Sanchez',
edad:15,
deportes:{
    favorito:'futbol',
    profesional:'baloncesto'
}
};

const{nombre,apellidos}=persona
console.log(nombre)
console.log(apellidos)
// 4. Usa desestructuración para extraer dos propiedades de un objeto y asígnalas
//    a nuevas variables con nombres diferentes
const{nombre:apodo,edad:anios}=persona
console.log(apodo)
console.log(anios)
// 5. Usa desestructuración para extraer dos propiedades de un objeto anidado
const{deportes:{favorito:deporte1,profesional:deporte2}}=persona
console.log(deporte1)
console.log(deporte2)
// 6. Usa propagación para combinar dos arrays en uno nuevo
let array1=[1,2,3,4,5];
let array2=[6,7,8,9,10];
let array3=[...array1,...array2]
console.log(array3)
// 7. Usa propagación para crear una copia de un array
let array4=[...array1]
console.log(array4)
// 8. Usa propagación para combinar dos objetos en uno nuevo
let futbol={
    herramienta1:'balon',
    color1:'blanco'
}

let baloncesto={
    herramienta2:'balon con rallas',
    color2:'naranja'
}

let deportes={...futbol,...baloncesto}
console.log(deportes)
// 9. Usa propagación para crear una copia de un objeto
let deporteFutbol={...futbol}
console.log(futbol)
// 10. Combina desestructuración y propagación