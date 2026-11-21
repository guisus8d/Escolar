<?php
declare(strict_types=1);

/**
 * Crea (o agrega) un usuario administrador desde la terminal.
 * Uso:  php bin/crear-admin.php
 */
if (PHP_SAPI !== 'cli') {
    exit("Solo desde la terminal.\n");
}
require dirname(__DIR__) . '/app/bootstrap.php';

function preguntar(string $texto, bool $oculto = false): string
{
    echo $texto;
    if ($oculto && stripos(PHP_OS, 'WIN') !== 0) {
        shell_exec('stty -echo');
        $v = trim((string) fgets(STDIN));
        shell_exec('stty echo');
        echo "\n";
        return $v;
    }
    return trim((string) fgets(STDIN));
}

try {
    $nombre = preguntar('Nombre completo: ');
    $email = preguntar('Correo electrónico: ');
    $pass = preguntar('Contraseña (mín. 10 caracteres): ', true);
    $pass2 = preguntar('Confirmar contraseña: ', true);

    $errores = Validator::run(['nombre' => $nombre, 'email' => $email], [
        'nombre' => 'required|max:120', 'email' => 'required|email|max:150',
    ], ['nombre' => 'El nombre', 'email' => 'El correo']);
    if (mb_strlen($pass) < 10) {
        $errores[] = 'La contraseña debe tener al menos 10 caracteres.';
    }
    if ($pass !== $pass2) {
        $errores[] = 'Las contraseñas no coinciden.';
    }
    if (!$errores && Usuario::emailExiste($email)) {
        $errores[] = 'Ya existe un usuario con ese correo.';
    }
    if ($errores) {
        fwrite(STDERR, "\nNo se creó el usuario:\n - " . implode("\n - ", $errores) . "\n");
        exit(1);
    }

    $rol = (int) Database::value("SELECT id FROM roles WHERE nombre = 'administrador'");
    Usuario::crear([
        'rol_id' => $rol, 'nombre' => $nombre, 'email' => $email,
        'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'activo' => 1,
    ]);
    echo "\nAdministrador creado. Inicia sesión en /admin/login\n";
} catch (DatabaseUnavailable $e) {
    fwrite(STDERR, "\nNo hay conexión con la base de datos. Revisa tu archivo .env y que hayas importado database/schema.sql.\n" . $e->getMessage() . "\n");
    exit(1);
}
