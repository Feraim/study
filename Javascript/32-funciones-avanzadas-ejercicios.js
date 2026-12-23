/*
Clase 12 - Funciones avanzadas
Vídeo: https://youtu.be/iJvLAZ8MJ2E?t=4112
*/



// 1. Crea una función que retorne a otra función
let saludo=function(nombre){
    console.log(`Hola que tal, me llamo ${nombre}`)
}
saludo("Mariano")
function saludoCompleto(saludo,nombre){
    return saludo(nombre)
}

saludoCompleto(saludo,'Pedro')

// 2. Implementa una función currificada que multiplique 3 números
function multiplicar(num,num2,num3){
    return(num*num2*num3)
}

function multiplicacion(num){
    return function(num2){
        return function(num3){
            return multiplicar(num,num2,num3)
        }
    }
}
let mult=multiplicacion(3)(5)
console.log(mult(5))
// 3. Desarrolla una función recursiva que calcule la potencia de un número elevado a un exponente

// 4. Crea una función createCounter() que reciba un valor inicial y retorne un objeto con métodos para increment(), decrement() y getValue(), utilizando un closure para mantener el estado
function createCounter(){
    let valorI=9
    return {
        increment:()=>{
            valorI++
            console.log(`${valorI}`)
        },
        decrement:()=>{
            valorI--
            console.log(`${valorI}`)
        },
        getValue:()=>{
            console.log(`${valorI}`)
        }
    }
    
}
let contador=createCounter()
contador.increment()
contador.decrement()
contador.getValue()
// 5. Crea una función sumManyTimes(multiplier, ...numbers) que primero sume todos los números (usando parámetros Rest) y luego multiplique el resultado por multiplier
function multiplier(sum,a){
    return sum*a
}

function sumManyTimes(...numerosos){
let resultado=0
for(let numero of numerosos){
    resultado+=numero
    }
    console.log(resultado)
    console.log(multiplier(resultado,2))
    
}

sumManyTimes(2,5,6,9,4)

// 6. Crea un Callback que se invoque con el resultado de la suma de todos los números que se le pasan a una función
function sumCalback(num,num2,callback){
    
    let resultado=num+num2
    callback(resultado)
}
sumCalback(3,4, function(resultado){console.log(`El resultado es ${resultado}`)})

// 7. Desarrolla una función parcial
function restar(a,b,c){
    return a-b-c
}

function parcial(a){
    return function(b,c){
            return restar(a,b,c)
        
    }
} 

let restarP=parcial(5)
console.log(restarP(8,9))

// 8. Implementa un ejemplo que haga uso de Spread
function restarSpread(a,b,c,d,e){
    
    return a+b+c+d+e
}

let numerosA=[4,7,9,7,5]
console.log(restarSpread(...numerosA))
// 9. Implementa un retorno implícito
let saludoss=()=>console.log("hola")
saludoss()
// 10. Haz uso del this léxico