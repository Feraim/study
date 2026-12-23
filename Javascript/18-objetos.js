//objetos
/*
1. Concepto y Creación de Objetos
Un objeto es una **colección de propiedades**, que son asociaciones entre un nombre (**clave**) 
y un **valor**. Si el valor de una propiedad es una función, se le llama **método**. 
El valor de una propiedad puede ser cualquier valor, excepto `undefined`.
**Creación de Objeto Literal:**
La forma más común de crear un objeto es mediante el **objeto literal**, utilizando llaves 
`{}` para delimitar una lista de pares `nombre_propiedad: valor` separados por comas.
*/
const coche={  
marca: "Seat",  
modelo: "León",  
año: 2021,  
ruedas: 4,  
precio: 12000 
}

/*
2. Acceso y Manipulación de Propiedades
Se accede a las propiedades de un objeto utilizando la notación punto (.) o la notación 
de corchetes ([]). Los objetos a veces son llamados Arrays Asociativos debido al acceso 
por cadena de valor en la notación de corchetes.

Acceder al valor=>
Se puede usar la notación punto (.) o corchetes ([]).=>
console.log(coche.marca);  console.log(coche["marca"]);

Modificar el valor=>
Se asigna un nuevo valor a la propiedad con el signo igual (=), usando cualquiera de las dos notaciones.=>
coche.ruedas=5; console.log(coche.ruedas);  coche['ruedas']=5; console.log(coche["ruedas"]);

Crear nuevas propiedades=>
Se realiza de la misma manera que la modificación de un valor.=>
coche.disponible=true; console.log(coche);  coche['disponible']=true;

Eliminar propiedades=>
Se utiliza la palabra reservada delete seguida del nombre de la propiedad.=>
delete coche.marca; console.log(coche);  delete coche['marca'];
*/

//4. Control de la Inmutabilidad (Congelado y Sellado)
//Para que los objetos actúen como constantes, se puede utilizar el modo estricto 
//("use strict";), que activa métodos de control de objetos.

/*
Congelado (Object.freeze()):
"Congela" el objeto para que no se puedan agregar, eliminar o modificar las propiedades existentes. 
Un objeto congelado no se puede descongelar. Se comprueba con Object.isFrozen().
*/
//Creamos el objeto
const coche6={  
marca: "Seat",  
modelo: "León",  
año: 2021};

//AL usar 'Object.freeze(objeto)', estamos congelando el objeto impidiendo que
//se pueda modificar, agreagr y eliminar
Object.freeze(coche);

//Intentamos modificarlo, si lo intentamos mostrar por consola nos va a dar error
coche.año=2020; //Esto no tendrá efecto o dará error en modo estricto

//Con 'Object.isFrozen(objeto))' comprobamos si el objeto está congelado
//Si lo está nos soltará un 'true', en caso contrario, un 'false'
console.log(Object.isFrozen(coche)); // Resultado: true

/*
Sellado (Object.seal()):
Sella el objeto, lo que permite modificar las propiedades existentes, pero impide agregar o 
eliminar propiedades nuevas. Se comprueba con Object.isSealed().
*/
//Creamos el objeto
const coche={  
marca: "Seat",  
modelo: "León",  
año: 2021};

//Funciona parecido al congelado
//Usamos 'Object.seal(objeto)', cono eso sellamos el objeto, lo que
//significa que no podemos eliminar ni agregar propiedades nuevas, pero si nos deja modificar
Object.seal(coche);

//Aqui modificamos el año del coche, si lo mostramos
//por consola con 'console.log(coche.año)', nos saldrá modificado
coche.año=2020; // Permite modificar la propiedad 'año'

//Aquí intentamos agregar una propiedad, no nos va a dejar y nos va a mostrar
//undefained'
coche.país= "España"; // No permite agregar nuevas propiedades

//Con 'Object.isSealed(objeto)) verificamos si el objeto está sellado
//Si lo está nos mostrará 'true', sino 'false'
console.log(Object.isSealed(coche)); // Resultado: true
