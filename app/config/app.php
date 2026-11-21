<?php
declare(strict_types=1);

return [
    'name'            => Env::get('APP_NAME', 'Escuela Primaria Profesor Germán López Trujillo'),
    'debug'           => filter_var(Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL),
    // Prefijo si el sitio vive en una subcarpeta (ej. /escolar). Vacío para la raíz.
    'base_path'       => rtrim((string) Env::get('APP_BASE_PATH', ''), '/'),
    'timezone'        => Env::get('APP_TIMEZONE', 'America/Mexico_City'),
    'session_minutes' => (int) Env::get('SESSION_MINUTES', '120'),
    'upload' => [
        'dir'       => ROOT . '/img/galeria',
        'max_bytes' => 8 * 1024 * 1024,
        'max_width' => 1920,
    ],
];
