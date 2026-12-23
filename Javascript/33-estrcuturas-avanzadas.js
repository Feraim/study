/*
===============================================================================
MASTER CLASS: JAVASCRIPT AVANZADO (UNIFICADO)
Temas: Funciones, Estructuras de Datos, Objetos, Clases, Asincronía y DOM
===============================================================================
*/
// (Metodos funcionales)
//Funcion de orden superior => Funcion que recibe otra funcion como argumento (callback)

//foreach => Sirve para recorrer cada uno de sus elementos

let numeros0=[1,2,3,4,5]
numeros0.forEach(element=>console.log(element)) 

//map => Crea un nuevo array aplicando una funcion a cada elemento del array

let numerosM=numeros0.map(element=>element*2)
console.log(numeros0)

//filter => Filtra elementos creando un nuevo array segun la condicion que le demos
let numerosP=numeros0.filter(element=>element%2===0)
console.log(numerosP)

//reduce => Realiza una funcion reductora devolviendo un unico valor

let sum=numeros0.reduce((previus/*Almacena el resultado de ir acumulando valores*/,current)=> previus+current,0)
console.log(sum)

//ARRAYS AVANZADOS 
 
//(manipulacion)

//flat (aplanar) => aplanar un array que tenga una profundidad especifica

let nestedArray=[1,[2,[3,[4]]]]
//a la hora de realizar una prueba meterlo en un array porque nos va a devolver otro
console.log(nestedArray.flat())
let flatArray=nestedArray.flat(2) 
//Si era un array tridimensional, ahora pasa a a ser uno bbidimensional
console.log(flatArray)

//flatmap =>  combinacion de flap+map

let frases=['hola mundo','adios mundo']
let espacios=frases.flatMap(frase=> frase.split(' ')) //criterio de aplanamiento
//split() => operacion asociada a los textos para realizar un recorte segun un critorio
//Recorre todos los textos segun el criterio y nos devuelve un array 
console.log(espacios)

//(ordenacion)

//sort=> Nos devuelve un nuevo array ordenado, con nuestro criterio

//Números: Si no le aplicamos un criterio los ordena de 1-9,si le poner un 11, 
//toma como referencia el 1, y colocaria el 11 antes que el dos

//Letras: Si ordenamos letras lo hara correctamente

let desordenado=[3,4,1,2,9,2,13,10]
let ordenado=desordenado.sort((a,b)=>a-b) //Est sería la manera correcta
console.log(ordenado)

let letrasD=['v','e','a']
let letrasO=letrasD.sort()
console.log(letrasO)

//reverse => ordena de manera contraria sin que nos de un nuevo array

console.log(ordenado.reverse())

//(busqueda)

//includes => Le pasamos un elemento, se encargara de buscar si existe en el array
//Si existe el elemento te dará true, al contrario false
console.log(ordenado.includes(4))

