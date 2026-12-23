//Map: Es como un diccionario
//Las estructuras de datos es para estructurar un conjunto de datos
//Esta compuesto por clave:valor 

//Declaración
let myMap=new Map()

console.log(myMap)
//Se mostrará como es un mapa

//Inizialización
//Añadir valores
myMap=new Map([
    ['nombre','brais'],
    ['email','correo@gmail.com'],
    ['age',21]
])

console.log(myMap)

//Metodos y propiedades

//set => actualiza o agrega elemento
//myMap.set('clave','valor')
myMap.set('alias','dogydod')
console.log(myMap)

//Para modificar elemento, la clave no puede estar repetida, el valor si
myMap.set('nombre','guillermo')
console.log(myMap)

//get => Recuperar valores, lo buscamos por su clave
console.log(myMap.get("nombre")) //Nos mostrará el valor de la clave nombre
console.log(myMap.get("nombres")) //Como la clave no existe me devolverá undefined

//has => Si la clave existe pero te devuelve o un true o un false
console.log(myMap.has("nombre")) //true
console.log(myMap.has("nombres")) //false

//delete => elimina claves y por ende su valor
myMap.delete("nombre"); //elimina nombre y su valor
console.log(myMap)

//keys => sirve para mostra el nombre de la clave
console.log(myMap.keys())

//values => sirve para mostra los valores sin la clave
console.log(myMap.values())

//size => nos muestra el tamaño del mapa -> No es una función
console.log(myMap.size)

//entries => recorre todo el mapa y lo nuestra
console.log(myMap.entries())

//clear => para borrar todo usamos clear
myMap.clear()
console.log(myMap) //Eliminamos todo el mapa

