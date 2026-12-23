
//3. Desestructuración de Objetos (Destructuring)

/*
Ejemplo de Desestructuración Básica (Extracción de propiedades):
La desestructuración permite desempaquetar propiedades de objetos y asignarlas a nuevas variables. 
El nombre de la variable debe coincidir con la clave de la propiedad.
*/
//Creamos el objeto
const coche2={  
marca: "Seat",  
modelo: "León",  
año: 2021 };

//'modelo', que es la propiedad que vamos a coger lo ponemos entre parentesis, 
//el igual(=) es referenciando al objeto de dónde vamos a cojer la propiedad
const {modelo}= coche;

console.log(modelo); // Resultado: León
//Al realizar estos pasos automaticamente la propiedad, se convierte en una variable 
//independiente que se queda con el mismo nombre

/*
Ejemplo de Renombrado de Variables:
Se puede asignar una propiedad a una variable con un nombre diferente usando la sintaxis 
propiedad: nuevoNombre.
*/
//Creamos el objeto
const coche3={  
marca: "Seat",  
modelo: "León",  
año: 2021 };

//En este paso estaremos realizando los mismo pero,
//con la diferencia que 'modelo' y 'marca' las vamos
//a renombrar por 'modelo: tipo' y 'marca: fabricante'.
const {modelo: tipo, marca: fabricante}= coche;

console.log(fabricante); // Resultado: Seat
//Al realizar estos pasos automaticamente la propiedad, se convierte en una variable 
//y a la vez, la renombramos con el nombre que nosotros queramos

/*
Ejemplo de Valores por Defecto:
Se puede establecer un valor por defecto (usando =) si la propiedad no existe o no tiene un 
valor definido (undefined).
*/
//Creamos el objeto
const coche4={  
marca: "Seat",  
modelo: "León",  
año: 2021 };

//Lo que vamos a hacer es crear un 'Plan B', lo que significa que
//en caso de que las propiedades 'matricula' y 'marca' no esten definidos en 
//el objeto y lo queremos declarar, al no existir en el objeto salta esa variable
//funcionando como un respaldo
const {matricula="0000", marca: fabricante2="ND"} = coche;
console.log(matricula); // Resultado: 0000

/*
Ejemplo de Desestructuración Anidada:
Se pueden desestructurar propiedades contenidas en objetos anidados usando la misma 
sintaxis de claves seguidas de llaves {}.
*/
//Creamos el objeto
const coche5={
  año: 2021,
  dimensiones:{   
  peso: 1318,   
  altura: 1.4}
};

//En este caso vamos a realizar una desestructuración anidada, 
//osea, como al principio con la diferencia que como 'dimensiones' anida 
//'peso' y 'altura', para acceder a ellos usamos ':'
const {año, dimensiones:{peso, altura}}=coche;
console.log(peso); // Resultado: 1318
