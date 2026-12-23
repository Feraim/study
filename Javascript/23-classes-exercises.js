/*
Clase 39 - Ejercicios: Clases
Vídeo: https://youtu.be/1glVfFxj8a4?t=18630
*/

// 1. Crea una clase que reciba dos propiedades
class Clase1{
constructor(nombre, apellidos){
    this.nombre=nombre
    this.apellidos=apellidos
    }
}

// 2. Añade un método a la clase que utilice las propiedades
Clase1.prototype.mostrarInformacion=function(nombre,apellidos="sin apellidos"){
console.log(`Mi nombre es ${this.nombre} y mi apellido es ${this.apellidos}`)
}
// 3. Muestra los valores de las propiedades e invoca a la función
let persona1=new Clase1('Adolfo','Dominguez')
persona1.mostrarInformacion()
// 4. Añade un método estático a la primera clase
Clase1.estatico=function(){
    console.log("Es una clase estática")
}
// 5. Haz uso del método estático
Clase1.estatico()
// 6. Crea una clase que haga uso de herencia
class Animal{
    constructor(raza,edad,patas){
    this.raza=raza
    this.edad=edad
    this.patas=patas
    }

    presentacion(raza, edad, patas){
        console.log(`La raza del animal es ${this.raza}, tiene ${this.edad} años, con ${this.patas} patas`)
    }
}

class Perro extends Animal{
    super(raza,edad,patas){
    this.raza=raza
    this.edad=edad
    this.patas=patas    
    }
}

const perro=new Perro('perro',3,4)
perro.presentacion()

// 7. Crea una clase que haga uso de getters y setters
class Coche{
    constructor(marca, kilometros, cv,año){
        this.marca=marca;
        this._kilometros=kilometros
        this.cv=cv
        this.año=año
    }

    set kilometros(kilometros){
        if(kilometros<0){
            console.log('El coche esta trucado')
        }else{
            this._kilometros==kilometros
        }
    }
    get kilometros(){
        return `${this._kilometros}`;
    }

    mostrarInformacionCoche(){
        console.log(`La marca del coche es ${this.marca}, con los kilometros ${this.kilometros}, cavallos ${this.cv} del año ${this.año}`)
    }
}
const bmw=new Coche('bmw', -100000, 136, 1999)
bmw.mostrarInformacionCoche()
// 8. Modifica la clase con getters y setters para que use propiedades privadas
class Ordenador{
    #precio
    constructor(procesador, grafica, ram, precio){
        
        this.procesador=procesador
        this.grafica=grafica
        this.ram=ram
        this.#precio=precio
    }

    set setprecio(precio){
        this.#precio=precio
    }

    get getprecio(){
        return this.#precio
    }

    hola(){
        console.log('Hola')
    }
} 

const notebook=new Ordenador('15-novena generacion', 'RTX 4090', '16gb')
console.log(notebook)
notebook.precio=3000
console.log(notebook.precio)
console.log(notebook)
// 9. Utiliza los get y set y muestra sus valores

// 10. Sobrescribe un método de una clase que utilice herencia 

class Hp extends Ordenador{
    constructor(procesador,grafica,ram,precio){
    super(procesador,grafica,ram,precio)
    }

    hola(){
        console.log('Hola men')
    }
}

const notebookHp=new Hp('15-novena generacion', 'RTX 4090', '16gb')
notebookHp.hola()