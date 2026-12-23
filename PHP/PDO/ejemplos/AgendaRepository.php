<?php
declare(strict_types=1); // Activa el tipado estricto en este archivo.

final class AgendaRepository // Encapsula todas las consultas SQL de la tabla agenda.
//A la hora de encapsular funciones siempre es mejor hacerlo con clases
{
    public function __construct(
        private readonly PDO $pdo, // Recibe la conexión PDO ya creada desde fuera, es el "espacio donde se guarda" la conexión; new PDO(...) es lo que "crea" la conexión.
        //Se crea dentro del constructor por una razón práctica de PHP: si lo pones ahí, PHP te obliga a pasar el objeto PDO cuando haces new AgendaRepository($pdo) y asigna el valor automáticamente en un solo paso.
        ) {}
    //Las llaves {} son simplemente el cuerpo vacío del constructor (porque no hace falta escribir $this->pdo = $pdo; dentro: PHP ya asigna esa propiedad automáticamente por tener private readonly PDO $pdo en los parámetros).

    public function insertar(string $nombre, string $tarea): void // Inserta un registro nuevo en agenda, 
    {
        // Prepara la consulta usando marcadores con nombre (:nom, :tar) para evitar inyección SQL.
        $sql  = 'INSERT INTO agenda (nombre, tarea) VALUES (:nom, :tar)'; //:nom y :tar son huecos reservados para los valores o datos
        $stmt = $this->pdo->prepare($sql);
        //Envía esa plantilla a la base de datos para que analice y compile su estructura
        //En este momento la base de datos ya sabe qué es instrucción SQL y qué será un dato, y te devuelve un objeto PDOStatement (que aquí llamas $stmt) listo para recibir valores.


        // Ejecuta la consulta pasando los valores de forma segura, mandando los datos reales
        //La base de datos los trata siempre como datos literales, nunca como comandos SQL, aunque el usuario escriba algo como
        $stmt->execute([
            ':nom' => $nombre,
            ':tar' => $tarea,
        ]);

        //Si concatenaras variables directo en el texto ("INSERT INTO agenda VALUES ('$nombre', ...)"), 
        //un texto malicioso podría "romper" las comillas y cambiar la orden SQL. Con prepare() + execute(), 
        //el hueco :nom ya quedó fijado como un dato antes de insertar el contenido de $nombre.
    }

    public function listarRecientes(): array // Consulta los registros ordenados del más reciente al más antiguo.
    {
        // Ejecuta una consulta fija sin variables externas y recupera todas las filas.
        $sqlSelect  = 'SELECT nombre, tarea FROM agenda ORDER BY id DESC';
        //$sqlSelect = ...: define la consulta fija que pide las columnas nombre y tarea de agenda, ordenadas del registro más nuevo al más antiguo (ORDER BY id DESC).
        $stmtSelect = $this->pdo->query($sqlSelect);
        //$stmtSelect = $this->pdo->query($sqlSelect);: envía la consulta directamente a la base de datos y devuelve un objeto PDOStatement ($stmtSelect) con el resultado listo para leer.
        return $stmtSelect->fetchAll(); // Devuelve un array de filas asociativas.
        //return $stmtSelect->fetchAll();: extrae todas las filas devueltas y las regresa como un array (por defecto asociativo si configuraste PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC en la conexión).
    }
}