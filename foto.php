<?php
require __DIR__ . '/conexion.php';
header('X-Content-Type-Options: nosniff');
if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
$id = $_GET['id'] ?? '';
if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/D', $id)) {
    http_response_code(404);
    exit;
}
try {
    $sentencia = conexion()->prepare('SELECT contenido FROM dulcefotos WHERE id = ?');
    $sentencia->execute([$id]);
    $contenido = $sentencia->fetchColumn();
    if ($contenido === false) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: image/jpeg');
    header('Cache-Control: public, max-age=31536000, immutable');
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        echo $contenido;
    }
} catch (Throwable $error) {
    http_response_code(503);
}
