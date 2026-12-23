//set: 

//Declaracion
let mySet=new Set();

//Inicialización
mySet=new Set(['Hola', 'que tal', 'como vas']);
console.log(mySet);

//Métodos comunes => add y delete

//add => Añade el elemento al final
mySet.add("elemento añadido");
console.log(mySet);

//delete => No borra el ultimo elemento, hay que indicar el valor exacto
mySet.delete("elemento añadido");
console.log(mySet);

//También si lo usamos en un console.log por ejemplo, si la operación se ha podido 
// llevar a cabo nos devuelve un true, sino un false, dada esta condición podremos 
//usarlo en condicionales

//has => Verificamos si existe. True si existe y false sino existe
console.log(mySet.has("Elemento añadido"))

//size => Para ver el tamaño del set
console.log(mySet.size)

//convertir set en array
let myArray=Array.from(mySet);
console.log(myArray)

//convertir un array en set
mySet=new Set(myArray);
console.log(mySet)

// La principal característica de Set es que no se permite duplicados,
//debe ser exactamente igual, si cambia una mayuscula por ejemplo se guarda en el set