<?php
declare(strict_types=1);

/** Acceso a app/config/*.php con notación de punto: Config::get('database.host'). */
final class Config
{
    private static array $items = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        [$file, $rest] = array_pad(explode('.', $key, 2), 2, null);
        if (!isset(self::$items[$file])) {
            $path = ROOT . '/app/config/' . $file . '.php';
            self::$items[$file] = is_file($path) ? require $path : [];
        }
        $value = self::$items[$file];
        if ($rest === null) {
            return $value;
        }
        foreach (explode('.', $rest) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
