<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

require ROOT . '/app/core/Env.php';
Env::load(ROOT . '/.env');

spl_autoload_register(static function (string $class): void {
    foreach (['core', 'models', 'controllers', 'controllers/admin'] as $dir) {
        $file = ROOT . '/app/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require ROOT . '/app/core/helpers.php';

date_default_timezone_set((string) Config::get('app.timezone'));
mb_internal_encoding('UTF-8');
ini_set('display_errors', Config::get('app.debug') ? '1' : '0');
error_reporting(E_ALL);

// La sesión solo se inicia en el panel (o si el visitante ya tiene cookie de sesión).
if (PHP_SAPI !== 'cli') {
    $path = Router::requestPath($_SERVER['REQUEST_URI'] ?? '/');
    if ($path === '/admin' || str_starts_with($path, '/admin/') || isset($_COOKIE['escolar_sid'])) {
        Session::start();
        Flash::boot();
    }
}
