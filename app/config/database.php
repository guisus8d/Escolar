<?php
declare(strict_types=1);

return [
    'driver'  => Env::get('DB_DRIVER', 'mysql'),   // 'mysql' (MySQL/MariaDB). 'sqlite' solo para pruebas locales.
    'host'    => Env::get('DB_HOST', '127.0.0.1'),
    'port'    => (int) Env::get('DB_PORT', '3306'),
    'name'    => Env::get('DB_NAME', 'escuela_primaria'),
    'user'    => Env::get('DB_USER', 'escuela_user'),
    'pass'    => Env::get('DB_PASS', ''),
    'charset' => 'utf8mb4',
    'sqlite'  => Env::get('DB_SQLITE', ROOT . '/database/test.sqlite'),
];
