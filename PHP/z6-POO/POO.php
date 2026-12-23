<?php
/*
1-Declarar una clase y crear un objeto
Para declarar una clase se utiliza la palabra Class seguido del nombre de la clase.
Para instanciar un objeto a partir de la clase se utiliza new
Sintaxis:

class NombreClase{
//Propiedades
//Metodos
}
$objeto= new NombreClase();
// Una vez creado un objeto se utiliza el operador (->) para acceder a una propiedad o a un método.
$objeto->propiedad;
$objeto->método(parámetros);
// Si desde dentro de la clase queremos acceder a una propiedad/método usaremos la palabra $this
$this->propiedad;
$this->método(parámetros);


Aunque se pueden declarar varias clases en el mismo archivo, es más recomendable crear una clase por
cada fichero, asi el fichero se llamará igual que la clase
Por ejemplo, si un fichero se llama Persona.php el código sería el siguiente:

class Persona{
    private string $nombre;
    public function setNombre(string $nom){
        $this->nombre=$nom;
    }
    public function imprimir(){
        echo $this->nombre;
        echo '<br>';
    }
}
$bruno = new Persona(); // creamos un objeto52224+
$bruno->setNombre("Bruno Díaz");
$bruno->imprimir();

/*
2-Encapsulación: Visibilidad de métodos y atributos
Accesos que permiten las palabras reservadas (public, protected y pivate) en métodos y propiedades,
llamados modificadores de acceso(o ámbito)
    - Private: 
        - Desde la misma clase
    - Protected:
        - Desde la misma clase que declara
        - Desde las clases que heredan esta clase
    - Public:
        - Desde la misma clase que declara
        - Desde las clases que heredan esta clase
        - Desde cualquier elemento fuera de la clase(desde los objetos)

Para cada propiedad se añaden métodos públicos(getter/setter)
public setPropiedad(tipo $param)
public getPropiedad():tipo
Las constantes se suelen definir como públicas para que sean accesibles por todos los recursos

3-Constructor
El constructor se define mediante el método __construct:
Es un método opcional
Puede tener o no parámetros
Solo puede haber un único constructor
El constructor se ejecuta despues de crear el objeto
El constructor no puede devolover datos
El constructor puede recibir parámetros que se utilizan normalmente para inicializar atributos
Debe ser un método publico (public function)

class Persona{
    private string $nombre;
    public function __construct(string $nom){
    $this->nombre=$nom;
    }
    public function imprimir(){
        echo $this->nombre;
        echo '<br>';
    }
}
$bruno=new Persona("Bruno Díaz");
$bruno->imprimir();

/*
4-El orden importa
A la hora de codificar el orden de los elementos debe ser:

declare(strict_types=1);
class NombreClase {
// propiedades
// constructor
// getters - setters
// resto de métodos
}

5-Llamada de métodos y propiedades no estáticas: dentro y fuera de la clase
Si llamamos a los métodos desde un ojeto de la clase la sintaxis es la siguiente:

//nombre del objeto->nombre del método
$micoche = new Coche;
$mazda = new Coche();
$mazda->girar();
$mazda->frenar();
echo "el coche tiene " . $mazda->ruedas . ' ruedas<br>';
$micoche->poner_color("rojo");
//$mazda->motor=8; Esta línea daría un error de acceso
//El atributo motor es private y sólo se puede acceder a él desde dentro de la clase.
$micoche->elegir_motor(2000);
var_dump($micoche);

//Si queremos llamar dentro de la clase a un método que pertenece a la misma clase la sintaxis sería

//$this->nombre del método
class Coche{
    public $ruedas;
    private $motor;
    //Poner como modificador var está obsoleto.
    //var $color;
    function construct(){
        $this->ruedas = 4;
        $this->motor = 1600;
        $this->color = "";
    }
    function arrancar(){ 
        
    }
    static function girar() {
        
    }
    function frenar(){
        
    }
    function poner_color($pintar){
    
    }
    function elegir_motor($motor){
        $this->motor= $motor;
    }
}


6-Clases estáticas
Son aquellas que contienen propiedades y métodos estáticos. Se declara con static y se referencia 
con el operador(::), en lugar de crear un objeto en la memoria accedes a sus funciones y datos
directamente utilizando el nombre de la clase y el operador.
Se usa cuando:
 - No hay estado que gusradar: No cesesitas crear múltiples 'copias' u objetos diferentes. La función
  siempre hará lo mismo llame a quien llame
 - Son funciones de utilidad: Operaciones matemáticas, validaciones de texto, conversiones con fechas.
 - Valores contantes globales: Cuando quieres almacenar un dato que será idéntico para toda la aplicación
Productor::nuevoProducto() //Desde fuera de la clase
Si desde un método queremos acceder a una propiedad estática o a otro método estático de la misma clase 
usaremos la referencia (self)
self::$numProductos //propiedad estática
self::metodoProductos() //método estático

7-Propiedades y clases estáticas
Las propiedades y métodos estáticos pertenecen a la clase en si mismaen lugar de una instancia específica.
Las propiedades y métodos estáticos son útiles para almacenar datos o comportamientos que son comunes
a todas las instancias.
 - Propiedades estáticas:
    Definición -> Se declara con la palabra static
    Acceso -> Se accede a ellas usando el operador de resolución de ámbito ::
    Comportamiento -> Su valor puede ser modificado a diferencia de las constantes cuyo valor es inmutable
    En php tabto const como static se utuilizan para definir miembros de la clase y se accede a ellos de 
    manera similar, su comportamineto y usos son diferentes.
    const:
        Inmutabilidad: Una constante no pude cambiar su valor
        Acceso: Se accede a constantes de clase usando el operador ::
        Visibilidad: Las constates son siempre públicas y no pueden tener modificadores
        de visibilidad (public, protected, private)
    static:
        Mutabilidad: Propiedad estática puede cambiar su valor durante la ejecución del programa
        Acceso: Se accede a las propeidades y métofos con ::
        Visibilidad: Las propiedades y métodos pueden tener modificadores de visibilidad(public, protected...)
    
    - Inicialización de propiedades estáticas y constamtes
    En php las propiedades estáticas solo pueden ser inicializadas utilizando un valor constante como:
     - Un string literal
     - Un número
     - Una constante definida
     - Con expresiones que puedan ser evaluadas ene l tiempo de compilación
    No se pueden utulizar expresiones o valores calculados para inizializar propiedades estáticas:

    class Ejemplo {
    public static $propiedadEstatica = 'Valor inicial'; // Correcto
    public static $numero = 42; // Correcto
    public static $constante = self::CONSTANTE; // Correcto si CONSTANTE es una constante de clase
    const CONSTANTE = 'Valor constante';
    }
    class Ejemplo {
    public static $propiedadEstatica = 'Valor inicial' . ' concatenado';
    //Correcto
    public static $numero = 21 * 2;
    //Corecto
    }

    /*
    Las constantes pueden ser utilizadas con cualquier valor constante, lo que incluye:
     - Valores literales
     - Constantes definidas
     - Expresiones que se evalúan en tiempo de compiación no en ejecución
    
    class Ejemplo{
    const CONSTANTE1 = 'Valor constante'; // Correcto
    const CONSTANTE2 = 42; // Correcto
    const CONSTANTE3 = self::CONSTANTE1 . ' concatenado'; // Correcto
    const CONSTANTE4 = 21 * 2; // Correcto
    }

    class Ejemplo {
    //const CONSTANTE1 = time(); // Incorrecto
    //const CONSTANTE2 = rand(1, 10); // Incorrecto
    }

    //veremos el siguiente ejemplo
    
        class Producto{
        // Constante para el IVA (valor fijo)
        const IVA = 0.23;
        // Propiedad estática para contar el número total de productos
        private static int $numProductos = 0;
        // Propiedad estática para contar cuántos productos hay de cada tipo
        private static array $productosPorTipo;
        // Propiedad para el nombre del producto (cada instancia tendrá su propio nombre)
        private string $nombre;
        // Constructor de la clase Producto
        public function construct(string $nombre){
        $this->nombre = $nombre;
        // Incrementamos el número total de productos
        self::$numProductos++;
        // Incrementamos el número de productos de este tipo
        if (isset(self::$productosPorTipo[$nombre])) {
        self::$productosPorTipo[$nombre]++;
        } else {
        self::$productosPorTipo[$nombre] = 1;
        }
        echo "Producto '$this->nombre' creado. Número total de productos: " . self::$numProductos . "<br>";
        }
        //Método estático de inicialización array de productos por tipo
        public static function inicializarTipo(): void{
        self::$productosPorTipo = [];
        }
        //Método estático para inicializar el número de productos
        public static function inicializarProductos(): void{
        self::$numProductos = 0;
        }
        // Método estático para obtener el número total de productos
        public static function getNumProductos(): int{
        return self::$numProductos;
        }
        // Método estático para obtener cuántos productos hay de cada tipo
        public static function getProductosPorTipo(): array{
        return self::$productosPorTipo;
        }
        // Método para obtener el nombre del producto (esto es para cada objeto individual)
        public function getNombre(): string{
        return $this->nombre;
        }
        }
        // Mostramos el valor de la constante IVA
        echo "El IVA es: " . Producto::IVA . "<br><br>";
        // Creamos varios objetos de la clase Producto
        $producto1 = new Producto("Portátil"); // Producto 1
        $producto2 = new Producto("Teléfono"); // Producto 2
        $producto3 = new Producto("Portátil"); // Producto 3 (otro del mismo tipo)
        $producto4 = new Producto("Tablet"); // Producto 4
        $producto5 = new Producto("Teléfono"); // Producto 5 (otro del mismo tipo)
        // Mostramos el número total de productos
        echo "<br>Número total de productos creados: " . Producto::getNumProductos() . "<br>";
        // Mostramos el número total de productos desde una instancia
        echo "Valor número total de productos en un objeto: " . $producto1->getNumProductos() . "<br>";
        // Mostramos cuántos productos hay de cada tipo
        echo "<br>Productos por tipo:<br>";
        foreach (Producto::getProductosPorTipo() as $tipo => $cantidad) {
        echo "Tipo: $tipo, Cantidad: $cantidad<br>";
        }
        //Inicializar el número de productos de la propiedad estática
        Producto::inicializarProductos();
        Producto::inicializarTipo();
        echo "<br>Número total de productos creados: " . Producto::getNumProductos() . "<br>";
        echo "<br>Productos por tipo:<br>";
        foreach (Producto::getProductosPorTipo() as $tipo => $cantidad) {
        echo "Tipo: $tipo, Cantidad: $cantidad<br>";
        }


8- Herencia

*/
?>