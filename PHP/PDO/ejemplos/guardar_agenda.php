<?php
declare(strict_types=1); // Activa el tipado estricto en este archivo.

// Carga la clase Database y la clase AgendaRepository.
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/AgendaRepository.php';

// Comprueba que la petición llegue por POST; si no, detiene la ejecución.
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    exit('Acceso no permitido.');
}

// Lee los campos del formulario, fuerza a string y elimina espacios sobrantes en los extremos.
$nombre = trim((string) ($_POST['nombre'] ?? ''));
$tarea  = trim((string) ($_POST['tarea'] ?? ''));

// Valida que ambos campos tengan contenido antes de tocar la base de datos.
if ($nombre === '' || $tarea === '') {
    exit('El nombre y la tarea son obligatorios.');
}

try {
    // Obtiene el objeto PDO usando el método estático de Database.
    $pdo = Database::connect();

    // Crea el repositorio inyectándole la conexión PDO.
    $agendaRepo = new AgendaRepository($pdo);

    // Inserta el nuevo registro y luego consulta la lista actualizada.
    $agendaRepo->insertar($nombre, $tarea);
    $tabla = $agendaRepo->listarRecientes();
} catch (PDOException $e) {
    // Registra el error real en el log del servidor y muestra un mensaje genérico al usuario.
    error_log('Error en consulta PDO: ' . $e->getMessage());
    exit('Ocurrió un error al guardar o consultar los datos.');
}
?>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Tarea</th>
        </tr>
    </thead>
    <tbody>
        <!-- Recorre cada fila devuelta por listarRecientes() -->
        <?php foreach ($tabla as $fila): ?>
            <tr>
                <!-- Escapa los datos antes de imprimirlos en HTML para evitar ataques XSS -->
                <td><?= htmlspecialchars((string) $fila['nombre'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $fila['tarea'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>