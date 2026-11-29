<?php
declare(strict_types=1);

final class Evento
{
    private static bool $listo = false;

    /** Agrega la columna `imagen` si la base de datos aún no la tiene (migración automática). */
    private static function asegurar(): void
    {
        if (self::$listo) {
            return;
        }
        self::$listo = true;
        try {
            Database::value('SELECT imagen FROM eventos LIMIT 1');
        } catch (Throwable $e) {
            Database::execute('ALTER TABLE eventos ADD COLUMN imagen VARCHAR(120) NULL');
        }
    }

    public static function proximos(int $limite = 5): array
    {
        self::asegurar();
        return Database::all(
            'SELECT * FROM eventos WHERE publicado = 1 AND COALESCE(fecha_fin, fecha_inicio) >= ?
             ORDER BY fecha_inicio, hora_inicio LIMIT ' . max(1, $limite),
            [date('Y-m-d')]
        );
    }

    public static function todos(): array
    {
        self::asegurar();
        return Database::all('SELECT * FROM eventos ORDER BY fecha_inicio DESC, id DESC');
    }

    public static function find(int $id): ?array
    {
        self::asegurar();
        return Database::one('SELECT * FROM eventos WHERE id = ?', [$id]);
    }

    public static function contarProximos(): int
    {
        self::asegurar();
        return (int) Database::value(
            'SELECT COUNT(*) FROM eventos WHERE publicado = 1 AND COALESCE(fecha_fin, fecha_inicio) >= ?',
            [date('Y-m-d')]
        );
    }

    public static function crear(array $d, ?int $autorId): int
    {
        self::asegurar();
        return Database::insert(
            'INSERT INTO eventos (creado_por, titulo, descripcion, fecha_inicio, fecha_fin, hora_inicio, lugar, publicado, imagen)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$autorId, $d['titulo'], $d['descripcion'], $d['fecha_inicio'], $d['fecha_fin'], $d['hora_inicio'], $d['lugar'], $d['publicado'], $d['imagen'] ?? null]
        );
    }

    public static function actualizar(int $id, array $d): void
    {
        self::asegurar();
        Database::execute(
            'UPDATE eventos SET titulo = ?, descripcion = ?, fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, lugar = ?, publicado = ?, imagen = ? WHERE id = ?',
            [$d['titulo'], $d['descripcion'], $d['fecha_inicio'], $d['fecha_fin'], $d['hora_inicio'], $d['lugar'], $d['publicado'], $d['imagen'] ?? null, $id]
        );
    }

    public static function alternar(int $id): void
    {
        Database::execute('UPDATE eventos SET publicado = 1 - publicado WHERE id = ?', [$id]);
    }

    public static function eliminar(int $id): void
    {
        Database::execute('DELETE FROM eventos WHERE id = ?', [$id]);
    }
}
