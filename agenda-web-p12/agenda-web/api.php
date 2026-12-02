<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $datos): void
{
    http_response_code($codigo);
    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

if (!isset($_SESSION['uid'])) {
    responder(401, [
        'error' => 'Inicia sesión para consultar tus eventos.'
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    responder(405, [
        'error' => 'Método no permitido. Usa GET.'
    ]);
}

require __DIR__ . '/conexion.php';

$usuarioId = (int) $_SESSION['uid'];
$q = mb_substr(trim($_GET['q'] ?? ''), 0, 60);
$categoriaId = (int) ($_GET['categoria'] ?? 0);

$condiciones = ['e.usuario_id = ?'];
$tipos = 'i';
$valores = [$usuarioId];

if ($q !== '') {
    // La doble barra invertida es necesaria para escapar %, _ y \ en LIKE.
    $patron = '%' . addcslashes($q, "%_\\") . '%';

    $condiciones[] = '(e.titulo LIKE ? OR e.descripcion LIKE ?)';
    $tipos .= 'ss';
    $valores[] = $patron;
    $valores[] = $patron;
}

if ($categoriaId > 0) {
    $condiciones[] = 'e.categoria_id = ?';
    $tipos .= 'i';
    $valores[] = $categoriaId;
}

$sql = "
    SELECT
        e.id,
        e.titulo,
        e.fecha,
        TIME_FORMAT(e.hora, '%H:%i') AS hora,
        c.nombre AS categoria,
        e.descripcion
    FROM eventos AS e
    INNER JOIN categorias AS c ON c.id = e.categoria_id
    WHERE " . implode(' AND ', $condiciones) . "
    ORDER BY e.fecha, e.hora
";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param($tipos, ...$valores);
$stmt->execute();

$eventos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$mysqli->close();

responder(200, [
    'usuario' => $_SESSION['nombre'] ?? '',
    'total' => count($eventos),
    'filtros' => [
        'q' => $q,
        'categoria' => $categoriaId
    ],
    'eventos' => $eventos
]);
