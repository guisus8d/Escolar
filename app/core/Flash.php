<?php
declare(strict_types=1);

/** Mensajes y datos que viven solo hasta la siguiente petición. */
final class Flash
{
    private static array $now = [];

    public static function boot(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }
        self::$now = $_SESSION['_flash'] ?? [];
        $_SESSION['_flash'] = [];
    }

    public static function set(string $key, mixed $value): void
    {
        Session::start();
        $_SESSION['_flash'][$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$now[$key] ?? $default;
    }
}
