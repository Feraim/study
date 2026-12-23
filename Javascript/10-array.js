let miarray=[1,2,4,5,6];
console.log(miarray);

let myarray=[];

//push - pop
myarray.push("Hola"); //Añade el valor en el ultimo puesto
myarray.push("que tal");
myarray.push("como vas");
console.log(myarray);
myarray.pop();//Elimina el valor en el ultimo puesto
console.log(myarray);

//shift-unshift
myarray.shift();//Elimina el valor en el primer puesto
console.log(myarray);
myarray.unshift("Hola","pana");//Agregar uno o mas elementos al principio del array
console.log(myarray);

//lenght -> Es una propiedas, no hay que usar los parentesis
console.log(myarray.length); //Nos muestra la longitud del array

//clear -> borra el array
myarray=[]; //Asi se borran los elementos
console.log(myarray.length);

//slice -> te devuelve una copia del array con los parametros que queramos
myarray.push("Hola","pana","que tal");
let nuevoArray=myarray.slice(1,2); 
//Lo añadimos a una variable nueva, que es dónde lo copiamos, el ultimo parametro que definimos no se ve 
console.log(nuevoArray);

// splice -> Elimina los elementos que estan dentro del parametro
let arraySplice=[2,7,4,2,65,7,56];
console.log(arraySplice);
arraySplice.splice(0,3); //El primero es el indice, el segundo los numero a eliminar
console.log(arraySplice);
