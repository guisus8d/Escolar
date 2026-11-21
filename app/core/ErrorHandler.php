<?php
declare(strict_types=1);

/** Convierte excepciones en páginas claras (instrucciones de BD o error 500). */
final class ErrorHandler
{
    public static function render(Throwable $e): void
    {
        $debug = (bool) Config::get('app.debug');
        $dbDown = $e instanceof DatabaseUnavailable;
        $noSchema = $e instanceof PDOException && in_array((string) $e->getCode(), ['42S02', '42S22', 'HY000'], true)
            && (stripos($e->getMessage(), 'no such table') !== false || stripos($e->getMessage(), "doesn't exist") !== false);

        if ($dbDown || $noSchema) {
            http_response_code(503);
            View::render('errors/db', [
                'titulo'  => 'Base de datos no configurada',
                'motivo'  => $noSchema ? 'esquema' : 'conexion',
                'detalle' => $debug ? $e->getMessage() : null,
                'dbName'  => (string) Config::get('database.name'),
            ], 'error');
            return;
        }

        error_log((string) $e);
        http_response_code(500);
        View::render('errors/500', [
            'titulo'  => 'Error del servidor',
            'detalle' => $debug ? $e->getMessage() . ' en ' . basename($e->getFile()) . ':' . $e->getLine() : null,
        ], 'error');
    }
}
