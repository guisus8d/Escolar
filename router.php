<?php
declare(strict_types=1);

/**
 * Enrutador para el servidor integrado de PHP:
 *   php -S 127.0.0.1:8000 -t public router.php
 * Sirve /img/logo y /img/galeria desde la carpeta img/ del proyecto
 * (img/data y cualquier otra subcarpeta NO se exponen).
 */
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (str_starts_with($path, '/img/')) {
    $allowed = ['/img/logo/', '/img/galeria/'];
    $file = realpath(__DIR__ . $path);
    $ok = false;
    foreach ($allowed as $prefix) {
        if (str_starts_with($path, $prefix)) {
            $ok = true;
        }
    }
    $types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'svg' => 'image/svg+xml'];
    $ext = strtolower(pathinfo((string) $file, PATHINFO_EXTENSION));
    if ($ok && $file && is_file($file) && str_starts_with($file, __DIR__ . '/img/') && isset($types[$ext])) {
        header('Content-Type: ' . $types[$ext]);
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: public, max-age=3600');
        readfile($file);
        return true;
    }
    http_response_code(404);
    echo 'No encontrado';
    return true;
}

if ($path !== '/' && is_file(__DIR__ . '/public' . $path)) {
    return false; // el servidor integrado sirve el archivo estático
}

require __DIR__ . '/public/index.php';
