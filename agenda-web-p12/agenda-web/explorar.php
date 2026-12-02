<?php
require __DIR__ . '/partes/sesion.php';
require __DIR__ . '/conexion.php';

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$categorias = $mysqli
    ->query('SELECT id, nombre FROM categorias ORDER BY nombre')
    ->fetch_all(MYSQLI_ASSOC);

$mysqli->close();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explorar eventos | AgendaWeb</title>
    <link rel="stylesheet" href="css/estilos.css?v=3">
</head>
<body>
    <header>
        <strong>AgendaWeb</strong>
        <span>Hola, <?= e($usuarioNombre) ?></span>
        <a href="index.php">Mi agenda</a>
        <a href="explorar.php" aria-current="page">Explorar</a>
        <a href="registrar.php">Nuevo evento</a>
        <a href="logout.php">Salir</a>
    </header>

    <main class="contenedor">
        <h1>Explorar mis eventos</h1>
        <p id="estado" role="status" aria-live="polite">Cargando eventos…</p>

        <form id="filtros" role="search">
            <label for="q">Buscar</label>
            <input
                type="search"
                id="q"
                maxlength="60"
                placeholder="Escribe para buscar…"
                aria-label="Buscar eventos"
            >

            <label for="categoria">Categoría</label>
            <select id="categoria" aria-label="Filtrar por categoría">
                <option value="0">Todas las categorías</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>">
                        <?= e($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <section class="grid" id="lista" aria-label="Eventos" aria-live="polite"></section>
    </main>

    <script src="js/explorar.js"></script>
</body>
</html>
