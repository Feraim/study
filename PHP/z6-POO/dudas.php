<?php
//CONSTRUCTOR
/* 
 * Es el método que se eejcuta automáticamnete en el momento que creas un objeto. Inicializa el objeto 
 * con datos desde el principio.
 * Sin constructor nos veriamos usados a gastar más líneas, con un constructor podemos inicializar un objeto
 * en una línea 
 * Ejemplo:

class Persona {
    private string $nombre;
    private int $edad;

    public function __construct(string $nombre, int $edad) {
        $this->nombre = $nombre;  // inicializa propiedades
        $this->edad   = $edad;
    }
}

// Sin constructor tendrías que hacer esto:
$p = new Persona();
$p->setNombre("Ana");
$p->setEdad(25);
// Con constructor, directamente:
$p = new Persona("Ana", 25);  // ← el __construct se dispara aquí
*/

//$this
/*
  Es la manera de decir o referenciarse a si mismo
*/

/*
//  Desde fuera de la clase (en otro archivo o en el script principal) usas -> sobre el objeto
// Archivo: index.php
require_once 'Persona.php';  // incluyes el archivo con la clase
$persona = new Persona("Ana", 25);  // creas el objeto
// Acceder a métodos públicos:
echo $persona->getNombre();    // flecha para métodos
echo $persona->getEdad();
// Acceder a propiedades públicas (si las hay):
echo $persona->nombre;         // solo si es public (mala práctica)

// :void
/*
Void le dice a php: este método no devuelve ningun valor con return, pero si puede imprimir
class Saludo {
    // void = no devuelve nada, pero SÍ puede hacer echo
    public function saludar(string $nombre): void {
        echo "Hola, $nombre";   // esto funciona, imprime en pantalla
        // return "algo";       // esto daría error con void
    }
    // Diferencia: esto SÍ devuelve
    public function obtenerSaludo(string $nombre): string {
        return "Hola, $nombre";  // ✅ devuelve el string
    }
}
$s = new Saludo();
$s->saludar("Ana");                     // imprime: Hola, Ana
echo $s->saludar("Ana");               // imprime: Hola, Ana (el echo del método)
                                        // pero el echo de fuera no recibe nada
$texto = $s->obtenerSaludo("Ana");     // $texto = "Hola, Ana"
echo $texto;                           // imprime: Hola, Ana
 - echo dentro del método imprime directamente en pantalla
 - return devuelve el valor para que quien llama al método lo pueda usar
 - Con void puedes hacer echo pero no return valor
*/

//Propiedades y métodos estáticos (desarrollado)
/*
Lo normal en POO es que cada objeto tenga sus propios datos. Los estáticos son lo contrario: 
pertenecen a la clase entera, no a cada objeto. Todos los objetos comparten el mismo valor.
class Contador {
    // Propiedad estática: compartida por TODOS los objetos
    private static int $total = 0;
    // Constante: como static pero inmutable
    const VERSION = "1.0";
    public function __construct() {
        self::$total++;  // cada vez que nace un objeto, suma 1
    }
    public static function getTotal(): int {
        return self::$total;
    }
}
$a = new Contador();
$b = new Contador();
$c = new Contador();
echo Contador::getTotal();  // 3 — todos comparten el mismo contador
echo Contador::VERSION;     // 1.0
*/

/*
Una clase abstracta es un molde incompleto. Define la estructura que deben tener sus hijas, 
pero ella misma no puede usarse directamente.

*/

/*
¿Qué es final? : Es lo opuesto a abstracta. Prohíbe que alguien herede de la clase o sobreescriba un método.
// final en un MÉTODO: no se puede sobreescribir en hijos
class Vehiculo {
    final public function arrancar(): void {
        echo "Motor encendido";
    }
}
class Coche extends Vehiculo {
    // public function arrancar() {} ←  ERROR, es final
}
// final en una CLASE: nadie puede heredar de ella
final class Singleton {
    // ...
}
// class OtroSingleton extends Singleton {} ←  ERROR
¿Para qué sirve? Para proteger código crítico que no debe modificarse. Por ejemplo, 
métodos de seguridad o de autenticación.
*/

/*
¿Cuál es el sentido de las interfaces?
Una interfaz es un contrato. Dice: "cualquier clase que me implemente, DEBE tener estos métodos". 
No implementa nada, solo declara qué debe existir.
El problema que resuelve:
Imagina que tienes un sistema de exportación. Puedes exportar a PDF, a Excel, a CSV... 
Todos deben tener un método exportar(), pero cada uno lo hace diferente.
interface Exportable {
    public function exportar(): string;  // sin cuerpo
    public function getNombre(): string;
}
class ExportPDF implements Exportable {
    public function exportar(): string {
        return "Exportando a PDF...";
    }
    public function getNombre(): string {
        return "PDF";
    }
}
class ExportCSV implements Exportable {
    public function exportar(): string {
        return "Exportando a CSV...";
    }
    public function getNombre(): string {
        return "CSV";
    }
}
// La función no le importa qué tipo exacto es,
// solo que cumpla el contrato Exportable:
function procesarExportacion(Exportable $exp): void {
    echo $exp->exportar();
}
procesarExportacion(new ExportPDF());  // funciona
procesarExportacion(new ExportCSV());  // también funciona
Una clase puede implementar múltiples interfaces (herencia múltiple)
Una interfaz puede extender varias interfaces
*/

/*
¿Qué son los Traits?
Un trait es un paquete de métodos reutilizables que puedes insertar en cualquier clase. 
Es la solución de PHP para reutilizar código sin herencia.
El problema: PHP solo permite heredar de UNA clase. Pero a veces necesitas comportamiento de "varios sitios".
trait Logueable {
    public function log(string $msg): void {
        echo "[LOG] $msg\n";
    }
}
trait Serializable {
    public function toJson(): string {
        return json_encode(get_object_vars($this));
    }
}
class Usuario {
    use Logueable, Serializable;  // incorpora ambos traits

    public function __construct(
        public string $nombre,
        public string $email
    ) {}
}
class Producto {
    use Logueable;  // también puede usarlo

    public function __construct(public string $nombre) {}
}
$u = new Usuario("Ana", "ana@mail.com");
$u->log("Usuario creado");       // del trait Logueable
echo $u->toJson();               // del trait Serializable
$p = new Producto("Laptop");
$p->log("Producto creado");      // también del trait Logueable
*/

/*
¿Qué son los métodos mágicos?
Son métodos especiales que PHP llama automáticamente en ciertas situaciones, sin que tú los invoques. 
Se identifican por el doble guión bajo __
class Persona {
    private array $datos = [];
    // Se llama automáticamente al hacer: new Persona()
    public function __construct(string $nombre) {
        $this->datos['nombre'] = $nombre;
        echo "Objeto creado\n";
    }
    // Se llama automáticamente al hacer: $p->cualquierCosa = valor
    // (cuando la propiedad no existe o es privada)
    public function __set(string $prop, mixed $valor): void {
        $this->datos[$prop] = $valor;
    }
    // Se llama automáticamente al hacer: echo $p->cualquierCosa
    public function __get(string $prop): mixed {
        return $this->datos[$prop] ?? null;
    }
    // Se llama automáticamente al hacer: echo $p
    public function __toString(): string {
        return "Persona: " . implode(', ', $this->datos);
    }
    // Se llama automáticamente cuando el objeto se destruye / fin del script
    public function __destruct() {
        echo "Objeto destruido\n";
    }
}
$p = new Persona("Ana");   // → "Objeto creado"
$p->edad = 25;             // → llama __set('edad', 25)
echo $p->edad;             // → llama __get('edad') → 25
echo $p;                   // → llama __toString() → "Persona: Ana, 25"
// Al final del script  → "Objeto destruido"
__toString → para poder hacer echo $objeto directamente
__construct → inicializar el objeto
__get/__set → acceder a propiedades dinámicas o privadas de forma controlada
__destruct → liberar recursos (cerrar conexiones de BD, archivos, etc.)
*/

/*
Funciones para inspeccionar objetos
Sirven para preguntarle cosas a un objeto o clase en tiempo de ejecución: 
qué clase es, qué métodos tiene, si existe una propiedad, etc. 
Muy útiles para depurar o hacer código genérico.
class Animal {
    public string $nombre = "Rex";
    protected int $edad = 5;

    public function comer(): void {}
    public function dormir(): void {}
}

class Perro extends Animal {
    public function ladrar(): void {}
}

$p = new Perro();

// ¿De qué clase es este objeto?
echo get_class($p);                    // "Perro"

// ¿De qué clase padre hereda?
echo get_parent_class($p);            // "Animal"

// ¿Es instancia de una clase?
var_dump($p instanceof Perro);        // true
var_dump($p instanceof Animal);       // true (también, por herencia)

// ¿Es subclase de otra?
var_dump(is_subclass_of($p, 'Animal')); // true

// ¿Existe la clase?
var_dump(class_exists('Perro'));       // true
var_dump(class_exists('Gato'));        // false

// ¿Existe un método?
var_dump(method_exists($p, 'ladrar')); // true
var_dump(method_exists($p, 'volar')); // false

// ¿Existe una propiedad?
var_dump(property_exists($p, 'nombre')); // true

// Lista de métodos de la clase
print_r(get_class_methods('Perro'));
// Array ( [0] => comer [1] => dormir [2] => ladrar )

// Propiedades accesibles del objeto (solo public)
print_r(get_object_vars($p));
// Array ( [nombre] => Rex )

// Crear alias de una clase
class_alias('Perro', 'Dog');
$d = new Dog();  // mismo que new Perro()

¿Cuándo los usarías en la práctica?
// Ejemplo real: función genérica que funciona con cualquier objeto
function mostrarInfo(object $obj): void {
    echo "Clase: " . get_class($obj) . "\n";
    echo "Padre: " . (get_parent_class($obj) ?: "ninguno") . "\n";
    echo "Métodos: " . implode(', ', get_class_methods($obj)) . "\n";

    if (method_exists($obj, 'mostrarResumen')) {
        echo $obj->mostrarResumen();  // solo llama si existe
    }
}
*/
?>