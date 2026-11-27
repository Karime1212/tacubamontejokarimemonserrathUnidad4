<?php

function conexion(): PDO
{
    static $conexion = null;

    if ($conexion === null) {
        $servidor = getenv('DB_HOST');
        $datos = $servidor !== false && $servidor !== ''
            ? [
                'servidor' => $servidor,
                'puerto' => (int) (getenv('DB_PORT') ?: 3306),
                'base' => getenv('DB_NAME') ?: 'db_crud_pdo',
                'usuario' => getenv('DB_USER') ?: 'dulce',
                'clave' => getenv('DB_PASSWORD') ?: ''
            ]
            : require __DIR__ . '/config/conexion.php';
        $cadena = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $datos['servidor'],
            $datos['puerto'],
            $datos['base']
        );

        $conexion = new PDO($cadena, $datos['usuario'], $datos['clave'], opciones());
    }

    return $conexion;
}

function opciones(): array
{
    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    if (getenv('DB_TLS') === '1') {
        $certificado = getenv('DB_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
        if (!is_file($certificado)) {
            throw new RuntimeException('No se encontró el certificado de la base.');
        }
        $opciones[PDO::MYSQL_ATTR_SSL_CA] = $certificado;
        $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    return $opciones;
}
