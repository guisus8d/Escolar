<?php
declare(strict_types=1);

final class Configuracion
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            foreach (Database::all('SELECT clave, valor FROM configuracion') as $row) {
                self::$cache[$row['clave']] = (string) $row['valor'];
            }
        }
        return self::$cache;
    }

    public static function get(string $clave): ?string
    {
        return self::all()[$clave] ?? null;
    }

    /** Guarda varios valores (inserta si no existen). $grupos: clave => grupo. */
    public static function guardar(array $valores, array $grupos = []): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        foreach ($valores as $clave => $valor) {
            $n = Database::execute('UPDATE configuracion SET valor = ? WHERE clave = ?', [$valor, $clave]);
            if ($n === 0 && !Database::value('SELECT 1 FROM configuracion WHERE clave = ?', [$clave])) {
                Database::execute(
                    'INSERT INTO configuracion (clave, valor, grupo) VALUES (?, ?, ?)',
                    [$clave, $valor, $grupos[$clave] ?? 'general']
                );
            }
        }
        $pdo->commit();
        self::$cache = null;
    }
}
