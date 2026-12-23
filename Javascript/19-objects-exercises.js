/*
Clase 34 - Ejercicios: Objetos
Vídeo: https://youtu.be/1glVfFxj8a4?t=15675
*/

// 1. Crea un objeto con 3 propiedades
let persona={
nombre:'Fernando',
apellidos:'Herrera',
edad:15
}

console.log(persona)
// 2. Accede y muestra su valor
console.log(persona['nombre'])
// 3. Agrega una nueva propiedad
persona.peso='90 kilos'
console.log(persona)
// 4. Elimina una de las 3 primeras propiedades
delete persona.edad
console.log(persona)
// 5. Agrega una función e invócala
persona.caminar=function(){
    return 'Hola puedo caminar'
}
console.log(persona.caminar())
// 6. Itera las propiedades del objeto
for(let clave in persona){
console.log(clave+":"+persona[clave])
}
// 7. Crea un objeto anidado
persona.mascota={
    perros:1,
    gatos:3,
    pajaros:0
}
// 8. Accede y muestra el valor de las propiedades anidadas
    console.log(persona.mascota)

// 9. Comprueba si los dos objetos creados son iguales
persona2={
nombre:'Fernando',
apellidos:'Aima',
edad:15
}
console.log(persona===persona2)
// 10. Comprueba si dos propiedades diferentes son iguales
console.log(persona.nombre===persona2.nombre)
console.log(persona.apellidos===persona2.apellidos)