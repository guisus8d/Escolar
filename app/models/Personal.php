<?php
declare(strict_types=1);

final class Personal
{
    private const BASE = 'SELECT p.*, c.nombre AS cargo, c.categoria FROM personal p JOIN cargos c ON c.id = p.cargo_id';
    private const ORDEN = "CASE c.categoria WHEN 'directivo' THEN 1 WHEN 'docente' THEN 2 WHEN 'administrativo' THEN 3 ELSE 4 END, p.orden, p.id";

    /** Personal activo agrupado por categoría (para el sitio público). */
    public static function publicoPorCategoria(): array
    {
        $grupos = array_fill_keys(array_keys(Cargo::CATEGORIAS), []);
        foreach (Database::all(self::BASE . ' WHERE p.activo = 1 ORDER BY ' . self::ORDEN) as $row) {
            $grupos[$row['categoria']][] = $row;
        }
        return $grupos;
    }

    public static function todos(): array
    {
        return Database::all(self::BASE . ' ORDER BY ' . self::ORDEN);
    }

    public static function find(int $id): ?array
    {
        return Database::one(self::BASE . ' WHERE p.id = ?', [$id]);
    }

    /** Totales y activos por categoría, para el dashboard. */
    public static function resumen(): array
    {
        $out = [];
        foreach (array_keys(Cargo::CATEGORIAS) as $cat) {
            $out[$cat] = ['total' => 0, 'activos' => 0];
        }
        $rows = Database::all(
            'SELECT c.categoria, COUNT(*) AS total, SUM(CASE WHEN p.activo = 1 THEN 1 ELSE 0 END) AS activos
             FROM personal p JOIN cargos c ON c.id = p.cargo_id GROUP BY c.categoria'
        );
        foreach ($rows as $r) {
            $out[$r['categoria']] = ['total' => (int) $r['total'], 'activos' => (int) $r['activos']];
        }
        return $out;
    }

    public static function crear(array $d): int
    {
        return Database::insert(
            'INSERT INTO personal (cargo_id, nombre, grado_grupo, correo, telefono, orden, activo) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$d['cargo_id'], $d['nombre'], $d['grado_grupo'], $d['correo'], $d['telefono'], $d['orden'], $d['activo']]
        );
    }

    public static function actualizar(int $id, array $d): void
    {
        Database::execute(
            'UPDATE personal SET cargo_id = ?, nombre = ?, grado_grupo = ?, correo = ?, telefono = ?, orden = ?, activo = ? WHERE id = ?',
            [$d['cargo_id'], $d['nombre'], $d['grado_grupo'], $d['correo'], $d['telefono'], $d['orden'], $d['activo'], $id]
        );
    }

    public static function alternar(int $id): void
    {
        Database::execute('UPDATE personal SET activo = 1 - activo WHERE id = ?', [$id]);
    }

    public static function eliminar(int $id): void
    {
        Database::execute('DELETE FROM personal WHERE id = ?', [$id]);
    }
}
