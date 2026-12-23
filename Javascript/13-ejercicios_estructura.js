//Crea un array que añmacene 5 animales
let animales=['perro','gato','pajaro','elefante','jirafa']
console.log(animales)
//Añade dos mas. Uno al principio y otro al final
animales.push('final')
animales.unshift('principio')
console.log(animales)
//Elimina el que se encuentra en la tercera posicion
animales.splice(2,1)
console.log(animales)
//Crea un set que almacene 5 libros
let libros=new Set(['Rapunzel','Cenicienta','Ratones a bordo','Lengua','Matematicas']);
console.log(libros)
//Añade dos mas, uno de ellos repetidos
libros.add('Ciencias')
libros.add('rapunzel')
console.log(libros)
//Elimina uno en concreto a tu elección
libros.delete('Ciencias')
console.log(libros)
//Crea un mapa que asocie un numeo del mes a tu nombre
let nombre=new Map([
    [1,'Enero'],
    [2,'Febrero'],
    [3,'Marzo'],
    [4,'Abril'],
    [5,'Mayo'],
    [6,'Junio'],
    [7,'Julio'],
    [8,'Agosto'],
    [9,'Septiembre'],
    [10,'Octubre'],
    [11,'Noviembre'],
    [12,'Diciembre'],
]) 

if(nombre.has(5)==true){
    console.log("El mes existe, es "+nombre.get(5))
}else{
    console.log("El mes no existe")
}

let verano=['junio','julio','agosto']

nombre.set(verano)
console.log(nombre)

let array=['hola','que tal']

let arraySet=new Set(array)
console.log(arraySet)

nombre.set(arraySet)
console.log(nombre)