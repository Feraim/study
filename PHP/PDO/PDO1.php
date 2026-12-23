<?php
declare(strict_types=1);

/*
 * ¿Qué es PDO?
 * Es la capa de acceso a bases de datos de PHP: nos da una forma uniforme
 * de conectarnos y ejecutar consultas en distintos motores (MySQL, MariaDB,
 * PostgreSQL, SQLite, etc.).
 *
 * CREAR LA CONEXIÓN
 * Para conectar PHP con MySQL necesitamos crear un objeto PDO:
 * - ¿A qué tipo de base de datos nos conectamos? (MySQL)
 * - ¿Dónde está? (Suele ser localhost o 127.0.0.1 si programas en tu PC)
 * - ¿Cómo se llama la base de datos?
 * - Usuario, contraseña y juego de caracteres.
 *
 * La unión de los datos de conexión del motor se llama DSN (Data Source Name)
 * —ojo: DSN, no DNS, que es el sistema de nombres de dominio de internet—.
 */

// 1. Credenciales y configuración de conexión
$host    = '127.0.0.1';
$db      = 'mi_base_de_datos';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

// DSN: dirección y parámetros de conexión para MySQL
$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

// 2. Opciones de PDO ("las reglas del juego")
// - PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION: hace que PDO lance una
//   PDOException ante cualquier error de conexión o SQL en vez de fallar en silencio.
// - PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC: devuelve cada fila como
//   un array asociativo usando los nombres de columna como claves.
// - PDO::ATTR_EMULATE_PREPARES => false: desactiva la emulación en el cliente
//   y usa sentencias preparadas nativas del motor (cuando el driver lo soporta).
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// 3. Intento de conexión con try / catch
// PDOException contiene información del fallo ($e->getMessage(), $e->getCode()).
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // En desarrollo puedes mostrar el detalle; en producción conviene registrar el error
    // en un log y mostrar un mensaje genérico.
    exit('Error de conexión con la base de datos: ' . $e->getMessage());
}

/*
 * CONSULTAS CON SENTENCIAS PREPARADAS
 * En POO, lo ideal es pasar $pdo al constructor de una clase (por ejemplo,
 * un repositorio) en lugar de depender de variables sueltas por todo el código.
 *
 * En el SQL usamos marcadores con nombre como :id o :nombre:
 * Es como un recuadro en blanco en un formulario; el SQL se analiza primero
 * y el valor se envía después como dato, evitando inyección SQL.
 */

// 1. Preparar la consulta ($stmt es un PDOStatement, no ejecuta SQL todavía)
$sql  = 'SELECT id, nombre, pais FROM usuarios WHERE pais = :pais';
$stmt = $pdo->prepare($sql);

// 2. Ejecutar pasando los valores (dispara la consulta con los datos)
$stmt->execute(['pais' => 'España']);

// 3. Leer resultados:
// - fetch(): devuelve una sola fila (o false si no hay más). Útil al buscar por ID.
// - fetchAll(): devuelve un array con todas las filas encontradas.
$usuarios = $stmt->fetchAll();

// Nota sobre closeCursor(): solo es necesario en casos concretos (por ejemplo,
// si dejas un cursor abierto antes de lanzar otra consulta en ciertos drivers).
// En consultas normales no hace falta llamarlo en cada bloque.

// Al imprimir datos en HTML, escapa siempre con htmlspecialchars()
foreach ($usuarios as $u) {
    echo htmlspecialchars((string) $u['nombre'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<br>';
}

// Tip: en archivos que solo contienen código PHP no hace falta cerrar ?>
// para evitar espacios en blanco accidentales tras el cierre.