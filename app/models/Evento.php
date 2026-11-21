<?php
declare(strict_types=1);

final class Evento
{
    public static function proximos(int $limite = 5): array
    {
        return Database::all(
            'SELECT * FROM eventos WHERE publicado = 1 AND COALESCE(fecha_fin, fecha_inicio) >= ?
             ORDER BY fecha_inicio, hora_inicio LIMIT ' . max(1, $limite),
            [date('Y-m-d')]
        );
    }

    public static function todos(): array
    {
        return Database::all('SELECT * FROM eventos ORDER BY fecha_inicio DESC, id DESC');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM eventos WHERE id = ?', [$id]);
    }

    public static function contarProximos(): int
    {
        return (int) Database::value(
            'SELECT COUNT(*) FROM eventos WHERE publicado = 1 AND COALESCE(fecha_fin, fecha_inicio) >= ?',
            [date('Y-m-d')]
        );
    }

    public static function crear(array $d, ?int $autorId): int
    {
        return Database::insert(
            'INSERT INTO eventos (creado_por, titulo, descripcion, fecha_inicio, fecha_fin, hora_inicio, lugar, publicado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$autorId, $d['titulo'], $d['descripcion'], $d['fecha_inicio'], $d['fecha_fin'], $d['hora_inicio'], $d['lugar'], $d['publicado']]
        );
    }

    public static function actualizar(int $id, array $d): void
    {
        Database::execute(
            'UPDATE eventos SET titulo = ?, descripcion = ?, fecha_inicio = ?, fecha_fin = ?, hora_inicio = ?, lugar = ?, publicado = ? WHERE id = ?',
            [$d['titulo'], $d['descripcion'], $d['fecha_inicio'], $d['fecha_fin'], $d['hora_inicio'], $d['lugar'], $d['publicado'], $id]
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
