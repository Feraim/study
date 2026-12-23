/*
Clase 43 - Ejercicios: Console
Vídeo: https://youtu.be/1glVfFxj8a4?t=21421
*/

// 1. Crea un función que utilice error correctamente
function mostrarError(num1){
    if(num1<0){
        console.error("Numero no valido ",new Error("Dato menor que cero"))
    }else{
        console.info("Dato válido")
    }
}

mostrarError(-1)
// 2. Crea una función que utilice warn correctamente
function mostrarError2(num1){
  if(num1<0){
        console.warn("El dato es menor de cero")
    }else{
        console.info("Dato válido")
    }
}

mostrarError2(-1)
// 3. Crea una función que utilice info correctamente
function mostrarError3(num1){
    if(num1<0){
        console.warn("El dato es menor de cero")
    }else{
        console.info("Dato válido")
    }
}

mostrarError3(-1)
// 4. Utiliza table
let tabla=[
    {tipo:'saludo', tipoSaludo:'hola'},
    {tipo:'despedida', tipoSaludo:'adios'}
]

console.table(tabla)

tabla=[
    ['bmw',320],
    ['audi','A5']
]

console.table(tabla)
// 5. Utiliza group

console.group('Persona:')
console.log('Nombre:william')
console.log('Profesión: Informático')
console.groupEnd()
// 6. Utiliza time
console.time("Tiempo de ejecución")
for(let i=0;i<=5;i++){
}
console.timeEnd('Tiempo de ejecución')
// 7. Valida con assert si un número es positivo
let nota=-2
console.assert(nota >= 0,"El numero es negativo")
console.log('klk')
// 8. Utiliza count
console.count('hola')
console.count('hola')
console.count('hola')
console.count('hola')
console.countReset('hola')
// 9. Utiliza trace

for(let numero2=9;numero2<10;numero2++){
console.trace()
}
// 10. Utiliza clear
console.clear()