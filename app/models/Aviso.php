<?php
declare(strict_types=1);

final class Aviso
{
    private const BASE = 'SELECT a.*, c.nombre AS categoria, c.slug AS categoria_slug, u.nombre AS autor
        FROM avisos a JOIN categorias_avisos c ON c.id = a.categoria_id LEFT JOIN usuarios u ON u.id = a.autor_id';
    private const VISIBLE = 'a.publicado = 1 AND a.fecha_publicacion <= ? AND (a.fecha_expiracion IS NULL OR a.fecha_expiracion >= ?)';

    public static function publicados(?int $categoriaId = null, int $limite = 50): array
    {
        $hoy = date('Y-m-d');
        $params = [$hoy, $hoy];
        $sql = self::BASE . ' WHERE ' . self::VISIBLE;
        if ($categoriaId !== null) {
            $sql .= ' AND a.categoria_id = ?';
            $params[] = $categoriaId;
        }
        return Database::all($sql . ' ORDER BY a.fecha_publicacion DESC, a.id DESC LIMIT ' . max(1, $limite), $params);
    }

    public static function publicadoPorSlug(string $slug): ?array
    {
        $hoy = date('Y-m-d');
        return Database::one(self::BASE . ' WHERE a.slug = ? AND ' . self::VISIBLE, [$slug, $hoy, $hoy]);
    }

    public static function todos(): array
    {
        return Database::all(self::BASE . ' ORDER BY a.fecha_publicacion DESC, a.id DESC');
    }

    public static function find(int $id): ?array
    {
        return Database::one(self::BASE . ' WHERE a.id = ?', [$id]);
    }

    public static function contar(): array
    {
        $hoy = date('Y-m-d');
        return [
            'publicados' => (int) Database::value(
                'SELECT COUNT(*) FROM avisos a WHERE ' . self::VISIBLE, [$hoy, $hoy]
            ),
            'borradores' => (int) Database::value('SELECT COUNT(*) FROM avisos WHERE publicado = 0'),
        ];
    }

    public static function recientes(int $n = 5): array
    {
        return Database::all(self::BASE . ' ORDER BY a.created_at DESC, a.id DESC LIMIT ' . max(1, $n));
    }

    public static function crear(array $d, ?int $autorId): int
    {
        return Database::insert(
            'INSERT INTO avisos (categoria_id, autor_id, titulo, slug, resumen, contenido, publicado, fecha_publicacion, fecha_expiracion)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$d['categoria_id'], $autorId, $d['titulo'], self::slugUnico($d['titulo']), $d['resumen'], $d['contenido'],
             $d['publicado'], $d['fecha_publicacion'], $d['fecha_expiracion']]
        );
    }

    public static function actualizar(int $id, array $d): void
    {
        Database::execute(
            'UPDATE avisos SET categoria_id = ?, titulo = ?, resumen = ?, contenido = ?, publicado = ?, fecha_publicacion = ?, fecha_expiracion = ? WHERE id = ?',
            [$d['categoria_id'], $d['titulo'], $d['resumen'], $d['contenido'], $d['publicado'], $d['fecha_publicacion'], $d['fecha_expiracion'], $id]
        );
    }

    public static function alternar(int $id): void
    {
        Database::execute('UPDATE avisos SET publicado = 1 - publicado WHERE id = ?', [$id]);
    }

    public static function eliminar(int $id): void
    {
        Database::execute('DELETE FROM avisos WHERE id = ?', [$id]);
    }

    private static function slugUnico(string $titulo): string
    {
        $base = slugify($titulo);
        $slug = $base;
        $i = 2;
        while (Database::value('SELECT 1 FROM avisos WHERE slug = ?', [$slug])) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
