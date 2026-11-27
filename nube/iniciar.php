<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require '/var/www/html/conexion.php';
require '/var/www/html/includes/funciones.php';
$etapa = 'validar configuracion';
try {
    $host = getenv('DB_HOST');
    $base = getenv('DB_NAME') ?: 'db_crud_pdo';
    if (!$host || !preg_match('/^[a-zA-Z0-9_]+$/D', $base)) {
        throw new RuntimeException('Revisa las variables de conexión.');
    }
    $etapa = 'conectar con TiDB';
    $servidor = new PDO(
        'mysql:host=' . $host . ';port=' . (int) (getenv('DB_PORT') ?: 4000) . ';charset=utf8mb4',
        getenv('DB_USER'), getenv('DB_PASSWORD'), opciones()
    );
    $etapa = 'crear la base';
    $servidor->exec('CREATE DATABASE IF NOT EXISTS `' . $base . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $etapa = 'abrir la base';
    $bd = conexion();
    $etapa = 'consultar las tablas';
    if (!$bd->query("SHOW TABLES LIKE 'dulceproductos'")->fetchColumn()) {
        $etapa = 'importar tablas y productos';
        $sql = file_get_contents('/var/www/html/database/postres.sql');
        $sql = str_replace('USE `db_crud_pdo`;', 'USE `' . $base . '`;', $sql);
        importar($bd, $sql);
    }
    $etapa = 'crear la tabla de fotos';
    $bd->exec('CREATE TABLE IF NOT EXISTS dulcefotos (id CHAR(32) PRIMARY KEY, contenido MEDIUMBLOB NOT NULL, creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $etapa = 'consultar el administrador';
    if (!$bd->query("SELECT id FROM dulceusuarios WHERE rol = 'admin' LIMIT 1")->fetchColumn()) {
        $nombre = trim(getenv('ADMIN_NAME') ?: 'admin');
        $correo = strtolower(trim(getenv('ADMIN_EMAIL') ?: ''));
        $clave = getenv('ADMIN_PASSWORD') ?: '';
        if (longitud($nombre) < 3 || longitud($nombre) > 100 || strlen($correo) > 190 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL) || !clavevalida($clave)) {
            throw new RuntimeException('Configura ADMIN_EMAIL y ADMIN_PASSWORD con datos válidos. La clave requiere ocho caracteres, número y símbolo.');
        }
        $etapa = 'crear el administrador';
        $consulta = $bd->prepare("INSERT INTO dulceusuarios (nombre, correo, contrasena, rol, correostatus) SELECT ?, ?, ?, 'admin', 'desactivado' WHERE NOT EXISTS (SELECT id FROM dulceusuarios WHERE rol = 'admin')");
        try {
            $consulta->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);
        } catch (PDOException $error) {
            if (!$bd->query("SELECT id FROM dulceusuarios WHERE rol = 'admin' LIMIT 1")->fetchColumn()) {
                throw $error;
            }
        }
        unset($clave);
    }
    echo "Base y administrador preparados.\n";
} catch (Throwable $error) {
    $mensaje = $error->getMessage();
    $privados = [];
    foreach (['DB_PASSWORD', 'ADMIN_PASSWORD', 'DB_USER', 'ADMIN_EMAIL'] as $variable) {
        $valor = getenv($variable);
        if ($valor !== false && $valor !== '') {
            $privados[] = $valor;
            $privados[] = rawurlencode($valor);
            $privados[] = urlencode($valor);
            $privados[] = str_replace("'", "''", $valor);
            $privados[] = addslashes($valor);
        }
    }
    usort($privados, fn($a, $b) => strlen($b) <=> strlen($a));
    $mensaje = str_replace($privados, '[oculto]', $mensaje);
    $mensaje = preg_replace('/[\x00-\x1F\x7F]/', ' ', $mensaje);
    fwrite(STDERR, 'No se pudo preparar la base. Etapa: ' . $etapa . ".\n");
    if ($error instanceof PDOException) {
        $estado = preg_replace('/[^a-zA-Z0-9]/', '', (string) ($error->errorInfo[0] ?? $error->getCode()));
        $codigo = (int) ($error->errorInfo[1] ?? 0);
        fwrite(STDERR, 'SQLSTATE: ' . $estado . '. Codigo de la base: ' . $codigo . ".\n");
    }
    fwrite(STDERR, 'Detalle: ' . substr($mensaje, 0, 1200) . "\n");
    exit(1);
}

function importar(PDO $bd, string $sql): void
{
    $consulta = '';
    $comillas = '';
    $largo = strlen($sql);
    for ($i = 0; $i < $largo; $i++) {
        $caracter = $sql[$i];
        if ($comillas !== '') {
            $consulta .= $caracter;
            if ($caracter === '\\' && $i + 1 < $largo) {
                $consulta .= $sql[++$i];
            } elseif ($caracter === $comillas) {
                if (($sql[$i + 1] ?? '') === $comillas) {
                    $consulta .= $sql[++$i];
                } else {
                    $comillas = '';
                }
            }
        } elseif (in_array($caracter, ["'", '"', '`'], true)) {
            $comillas = $caracter;
            $consulta .= $caracter;
        } elseif ($caracter === ';') {
            if (trim($consulta) !== '') {
                $bd->exec($consulta);
            }
            $consulta = '';
        } else {
            $consulta .= $caracter;
        }
    }
    if (trim($consulta) !== '') {
        $bd->exec($consulta);
    }
}
