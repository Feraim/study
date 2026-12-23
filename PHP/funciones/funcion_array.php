/*
=================================================================================
       GUÍA RÁPIDA: FUNCIONES DE ARRAYS EN PHP (COPIAR Y PEGAR)
=================================================================================

| CATEGORÍA            | FUNCIÓN             | DESCRIPCIÓN CORTA                                     | ¿MODIFICA EL ORIGINAL? |
|----------------------|---------------------|-------------------------------------------------------|-------------------------|
| MODIFICACIÓN         | array_push()        | Agrega uno o más elementos al FINAL del array.        | SÍ                      |
|                      | array_pop()         | Elimina y devuelve el ÚLTIMO elemento.                | SÍ                      |
|                      | array_unshift()     | Agrega uno o más elementos al PRINCIPIO.              | SÍ                      |
|                      | array_shift()       | Elimina y devuelve el PRIMER elemento.                | SÍ                      |
|----------------------|---------------------|-------------------------------------------------------|-------------------------|
| BÚSQUEDA             | in_array()          | Devuelve true/false si un valor existe en el array.   | NO                      |
|                      | array_search()      | Busca un valor y devuelve su clave/posición o false.  | NO                      |
|                      | array_key_exists()  | Verifica si una clave (key) específica existe.         | NO                      |
|----------------------|---------------------|-------------------------------------------------------|-------------------------|
| TRANSFORMACIÓN       | array_map()         | Modifica cada elemento usando una función callback.    | NO (Devuelve uno nuevo) |
|                      | array_filter()      | Filtra elementos usando una condición (true/false).   | NO (Devuelve uno nuevo) |
|                      | array_column()      | Extrae una sola columna de un array multidimensional. | NO (Devuelve uno nuevo) |
|----------------------|---------------------|-------------------------------------------------------|-------------------------|
| ORDENACIÓN           | sort()              | Ordena de menor a mayor (resetea las claves a 0,1,2). | SÍ                      |
|                      | rsort()             | Ordena de mayor a menor (reversa, resetea claves).     | SÍ                      |
|                      | asort()             | Ordena de menor a mayor MANTENIENDO las claves/keys.  | SÍ                      |
|                      | ksort()             | Ordena el array alfabética o numéricamente por CLAVE.  | SÍ                      |
|----------------------|---------------------|-------------------------------------------------------|-------------------------|
| UTILIDADES           | count()             | Cuenta el número total de elementos (tamaño).         | NO                      |
|                      | array_unique()      | Elimina todos los valores duplicados.                 | NO (Devuelve uno nuevo) |
|                      | array_merge()       | Une/fusiona dos o más arrays en uno solo.             | NO (Devuelve uno nuevo) |
|                      | array_keys()        | Extrae y devuelve todas las claves del array.         | NO (Devuelve uno nuevo) |
|                      | array_values()      | Extrae y devuelve todos los valores del array.        | NO (Devuelve uno nuevo) |

=================================================================================
       EJEMPLOS RÁPIDOS DE SINTAXIS (CÓMO SE USA CADA UNA)
=================================================================================
*/

// --- 1. MODIFICACIÓN ---
// $lista = ['A', 'B'];
// array_push($lista, 'C');        // $lista ahora es ['A', 'B', 'C']
// $ultimo = array_pop($lista);    // $ultimo = 'C', $lista vuelve a ser ['A', 'B']
// array_unshift($lista, 'Z');     // $lista ahora es ['Z', 'A', 'B']
// $primero = array_shift($lista); // $primero = 'Z', $lista vuelve a ser ['A', 'B']

// --- 2. BÚSQUEDA ---
// $frutas = ['m' => 'manzana', 'p' => 'pera'];
// $existe = in_array('pera', $frutas);        // Devuelve: true
// $clave  = array_search('manzana', $frutas); // Devuelve: 'm'
// $tiene  = array_key_exists('p', $frutas);   // Devuelve: true

// --- 3. TRANSFORMACIÓN ---
// $numeros = [1, 2, 3, 4];
// $dobles  = array_map(fn($n) => $n * 2, $numeros);       // Devuelve: [2, 4, 6, 8]
// $pares   = array_filter($numeros, fn($n) => $n % 2==0); // Devuelve: [2, 4]

// --- 4. ORDENACIÓN ---
// $precios = ['B' => 50, 'A' => 10, 'C' => 30];
// sort($precios);  // $precios pasa a ser [0 => 10, 1 => 30, 2 => 50] (¡Pierde las letras!)
// asort($precios); // $precios pasa a ser ['A' => 10, 'C' => 30, 'B' => 50] (Mantiene letras)
// ksort($precios); // $precios pasa a ser ['A' => 10, 'B' => 50, 'C' => 30] (Ordena por letras)

// --- 5. UTILIDADES ---
// $num = count([1, 2, 3]); // Devuelve: 3
// $unicos = array_unique([1, 1, 2, 2]); // Devuelve: [1, 2]
// $unidos = array_merge([1, 2], [3, 4]); // Devuelve: [1, 2, 3, 4]