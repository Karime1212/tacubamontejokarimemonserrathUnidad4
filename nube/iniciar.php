<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require '/var/www/html/conexion.php';
require '/var/www/html/includes/funciones.php';
try {
    $host = getenv('DB_HOST');
    $base = getenv('DB_NAME') ?: 'db_crud_pdo';
    if (!$host || !preg_match('/^[a-zA-Z0-9_]+$/D', $base)) {
        throw new RuntimeException('Revisa las variables de conexión.');
    }
    $servidor = new PDO(
        'mysql:host=' . $host . ';port=' . (int) (getenv('DB_PORT') ?: 4000) . ';charset=utf8mb4',
        getenv('DB_USER'), getenv('DB_PASSWORD'), opciones()
    );
    $servidor->exec('CREATE DATABASE IF NOT EXISTS `' . $base . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $bd = conexion();
    if (!$bd->query("SHOW TABLES LIKE 'dulceproductos'")->fetchColumn()) {
        $sql = file_get_contents('/var/www/html/database/postres.sql');
        $sql = str_replace('USE `db_crud_pdo`;', 'USE `' . $base . '`;', $sql);
        importar($bd, $sql);
    }
    $bd->exec('CREATE TABLE IF NOT EXISTS dulcefotos (id CHAR(32) PRIMARY KEY, contenido MEDIUMBLOB NOT NULL, creado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    if (!$bd->query("SELECT id FROM dulceusuarios WHERE rol = 'admin' LIMIT 1")->fetchColumn()) {
        $nombre = trim(getenv('ADMIN_NAME') ?: 'admin');
        $correo = strtolower(trim(getenv('ADMIN_EMAIL') ?: ''));
        $clave = getenv('ADMIN_PASSWORD') ?: '';
        if (longitud($nombre) < 3 || longitud($nombre) > 100 || strlen($correo) > 190 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL) || !clavevalida($clave)) {
            throw new RuntimeException('Configura ADMIN_EMAIL y ADMIN_PASSWORD con datos válidos. La clave requiere ocho caracteres, número y símbolo.');
        }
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
    fwrite(STDERR, $error instanceof PDOException ? "No se pudo preparar la base. Revisa conexión, TLS y permisos.\n" : $error->getMessage() . "\n");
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
