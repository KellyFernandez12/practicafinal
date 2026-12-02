<?php
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';

function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

$cats = $mysqli->query(
    'SELECT id, nombre FROM categorias ORDER BY nombre'
)->fetch_all(MYSQLI_ASSOC);

$stmt = $mysqli->prepare(
    "SELECT titulo, fecha, TIME_FORMAT(hora, '%H:%i') AS hora,
            categoria_id, descripcion
       FROM eventos
      WHERE id = ? AND usuario_id = ?"
);
$stmt->bind_param('ii', $id, $usuarioId);
$stmt->execute();
$ev = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ev) {
    http_response_code(404);
    exit('Ese evento no existe.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $fecha = $_POST['fecha'] ?? '';
    $hora = $_POST['hora'] ?? '';
    $categoriaId = (int) ($_POST['categoria_id'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');

    if ($titulo === '' || $fecha === '' || $categoriaId < 1) {
        $error = 'Completa los campos obligatorios.';
    } else {
        $horaBD = $hora === '' ? null : $hora;
        $stmt = $mysqli->prepare(
            'UPDATE eventos
                SET titulo = ?, fecha = ?, hora = ?, categoria_id = ?, descripcion = ?
              WHERE id = ? AND usuario_id = ?'
        );
        $stmt->bind_param(
            'sssisii',
            $titulo,
            $fecha,
            $horaBD,
            $categoriaId,
            $descripcion,
            $id,
            $usuarioId
        );
        $stmt->execute();
        $stmt->close();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar evento</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<main class="contenedor">
    <h1>Editar evento</h1>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>Título
            <input name="titulo" value="<?= e($ev['titulo']) ?>" required>
        </label>
        <label>Fecha
            <input type="date" name="fecha" value="<?= e($ev['fecha']) ?>" required>
        </label>
        <label>Hora
            <input type="time" name="hora" value="<?= e($ev['hora'] ?? '') ?>">
        </label>
        <label>Categoría
            <select name="categoria_id" required>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (int) $ev['categoria_id'] === (int) $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Descripción
            <textarea name="descripcion"><?= e($ev['descripcion'] ?? '') ?></textarea>
        </label>
        <button type="submit">Guardar cambios</button>
        <a href="index.php">Cancelar</a>
    </form>
</main>
</body>
</html>
