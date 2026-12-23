//Funciones - ejercicios

//1
function suma(uno,dos){
console.log(uno+dos)
}
suma(2,6)
//2
function numeroMayor(numeros){
let numero=0;
for(let i=0;i<numeros.length;i++){
    if(numeros[i]>numero){
        numero=numeros[i]
    }
}
console.log(numero)
}
let numero=[4,8,3,60,8,57,4,3]
numeroMayor(numero)
//3
function vocal(frase){
let vocales="aeiou";
let contador=0;
for(let i=0;i<frase.length;i++){
    for(let j=0;j<vocales.length;j++){
        if(frase[i]===vocales[j]){
            contador++
        }
    }
}
console.log(contador)
}
let parrafo="Hola que tal mijo"
vocal(parrafo)
//4
function arrayString(cadena){
    let cadenaDos=[]
for(let i=0;i<cadena.length;i++){
    cadena[i]=cadena[i].toUpperCase()
    cadenaDos.push(cadena[i])
}
console.log(cadenaDos)
}
let frases=['hola manito','klk mi pana','kiubo parcero']
arrayString(frases)
//5
function primo(numero){
if (numero>1&&numero%numero==0&&numero/numero==2){
console.log("Es primo")
}else{
    console.log("No es primo")
}
}

primo(41)
//6

function dosArrays(numeroUno,numeroDos){
let tercerArray=[]
for(let i=0;i<primerArray.length;i++){
tercerArray.push(primerArray[i])   
}
console.log(tercerArray)
for(let i=0;i<segundoArray.length;i++){
tercerArray.push(segundoArray[i])
}

console.log(tercerArray)
}

let primerArray=[2,4,7,8,31]
let segundoArray=[2,4,5,6,7]
dosArrays(primerArray, segundoArray)
