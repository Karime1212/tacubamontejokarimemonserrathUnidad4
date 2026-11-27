<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require '/var/www/html/conexion.php';
require '/var/www/html/includes/funciones.php';
$bd = conexion();
if ((int) $bd->query("SELECT GET_LOCK('dulceinstalacion', 10)")->fetchColumn() !== 1) {
    fwrite(STDERR, "No se pudo bloquear la creación.
");
    exit(1);
}
try {
    if ($bd->query("SELECT id FROM dulceusuarios WHERE rol = 'admin' LIMIT 1")->fetch()) {
        throw new RuntimeException('Ya existe un administrador. No se modifica.');
    }
    echo "Nombre: ";
    $nombre = trim(fgets(STDIN) ?: '');
    echo "Correo: ";
    $correo = strtolower(trim(fgets(STDIN) ?: ''));
    echo "Contraseña (se mostrará en esta terminal privada): ";
    $clave = rtrim(fgets(STDIN) ?: '', "
");
    if (longitud($nombre) < 3 || longitud($nombre) > 100 ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 190 || !clavevalida($clave)) {
        throw new RuntimeException('Datos inválidos. Usa 8 caracteres, número y símbolo en la contraseña.');
    }
    $q = $bd->prepare("INSERT INTO dulceusuarios (nombre, correo, contrasena, rol, correostatus) VALUES (?, ?, ?, 'admin', 'desactivado')");
    $q->execute([$nombre, $correo, password_hash($clave, PASSWORD_DEFAULT)]);
    unset($clave);
    echo "Administrador creado. Abre /admin/ingreso.php.
";
} catch (Throwable $error) {
    fwrite(STDERR, $error instanceof PDOException ? "No se pudo crear la cuenta. Comprueba si el correo ya existe.
" : $error->getMessage() . "
");
    exit(1);
} finally {
    $bd->query("SELECT RELEASE_LOCK('dulceinstalacion')");
}
