<?php
require __DIR__ . '/conexion.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$instancia = getenv('APP_INSTANCE') ?: 'xampp';
header('X-Instancia: ' . $instancia);
try {
    conexion()->query('SELECT 1 FROM dulceproductos LIMIT 1');
    http_response_code(200);
    echo json_encode(['estado' => 'listo', 'instancia' => $instancia]);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['estado' => 'no disponible']);
}
