<?php
declare(strict_types=1);

final class Categoria
{
    public static function todas(): array
    {
        return Database::all('SELECT * FROM categorias_avisos ORDER BY id');
    }

    public static function opciones(): array
    {
        $out = [];
        foreach (self::todas() as $c) {
            $out[$c['id']] = $c['nombre'];
        }
        return $out;
    }

    public static function existe(int $id): bool
    {
        return (bool) Database::value('SELECT 1 FROM categorias_avisos WHERE id = ?', [$id]);
    }

    public static function porSlug(string $slug): ?array
    {
        return Database::one('SELECT * FROM categorias_avisos WHERE slug = ?', [$slug]);
    }
}
