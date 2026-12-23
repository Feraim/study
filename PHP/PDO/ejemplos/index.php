<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/AgendaRepository.php';

$pdo = Database::connect(); //Llama al método estático connect() de Database para abrir la conexión a la base de datos y guarda el objeto PDO resultante en $pdo.
$agendaRepository = new AgendaRepository($pdo);
//$agendaRepository = new AgendaRepository($pdo); — Crea una instancia de AgendaRepository pasándole $pdo por el constructor para guardar esa conexión dentro del objeto y usarla en sus métodos.
$error = null;
//Inicializa la variable $error como null para indicar que, al cargar la página, todavía no hay ningún mensaje de error de validación.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $tarea  = trim((string) ($_POST['tarea'] ?? ''));

    if ($nombre === '' || $tarea === '') {
        $error = 'Debes completar tanto el nombre como la tarea.';
    } else {
        $agendaRepository->insertar($nombre, $tarea);

        // Patrón Post/Redirect/Get para evitar duplicados al recargar la página
        header('Location: ' . $_SERVER['PHP_SELF']);
        //Evita que, al enviar el formulario y luego recargar la página (F5), se vuelva a guardar la misma tarea por duplicado (y que el navegador pregunte si quieres reenviar los datos).
        exit;
    }
}

$filas = $agendaRepository->listarRecientes();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda</title>
</head>
<body>
    <h1>Agenda</h1>

    <?php if ($error !== null): ?> //Si $error es null (la carga normal de la página), PHP omite el <p>...</p> y no se pinta nada.
        <p><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <!--<?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>: imprime el texto de $error escapando caracteres especiales para evitar XSS, incluso si el mensaje incluyera algún carácter conflictivo.-->
    <?php endif; ?>

    <form action="" method="POST">
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required maxlength="100">
        </div>

        <div>
            <label for="tarea">Tarea</label>
            <input type="text" id="tarea" name="tarea" required maxlength="255">
        </div>

        <button type="submit">Guardar</button>
    </form>

    <h2>Tareas recientes</h2>

    <?php if ($filas === []): ?>
        <p>No hay tareas registradas todavía.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Tarea</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filas as $fila): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $fila['nombre'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $fila['tarea'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>