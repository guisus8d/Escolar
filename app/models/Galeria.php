<?php
declare(strict_types=1);

final class Galeria
{
    public static function publicas(int $limite = 200): array
    {
        return Database::all(
            'SELECT * FROM galeria WHERE activo = 1 ORDER BY orden, id LIMIT ' . max(1, $limite)
        );
    }

    public static function todas(): array
    {
        return Database::all('SELECT * FROM galeria ORDER BY orden, id');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM galeria WHERE id = ?', [$id]);
    }

    public static function contar(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM galeria');
    }

    public static function crear(string $archivo, ?string $titulo, ?int $autorId): int
    {
        $orden = (int) Database::value('SELECT COALESCE(MAX(orden), 0) FROM galeria') + 1;
        return Database::insert(
            'INSERT INTO galeria (subido_por, titulo, archivo, orden) VALUES (?, ?, ?, ?)',
            [$autorId, $titulo, $archivo, $orden]
        );
    }

    public static function actualizar(int $id, ?string $titulo, ?string $descripcion): void
    {
        Database::execute('UPDATE galeria SET titulo = ?, descripcion = ? WHERE id = ?', [$titulo, $descripcion, $id]);
    }

    public static function alternar(int $id): void
    {
        Database::execute('UPDATE galeria SET activo = 1 - activo WHERE id = ?', [$id]);
    }

    public static function eliminar(int $id): void
    {
        Database::execute('DELETE FROM galeria WHERE id = ?', [$id]);
    }

    /** Sube o baja una foto una posición y renumera el orden. */
    public static function mover(int $id, string $direccion): void
    {
        $ids = array_map('intval', array_column(self::todas(), 'id'));
        $pos = array_search($id, $ids, true);
        if ($pos === false) {
            return;
        }
        $dest = $direccion === 'arriba' ? $pos - 1 : $pos + 1;
        if ($dest < 0 || $dest >= count($ids)) {
            return;
        }
        [$ids[$pos], $ids[$dest]] = [$ids[$dest], $ids[$pos]];
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        foreach ($ids as $i => $gid) {
            Database::execute('UPDATE galeria SET orden = ? WHERE id = ?', [$i + 1, $gid]);
        }
        $pdo->commit();
    }
}
