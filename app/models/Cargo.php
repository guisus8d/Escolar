<?php
declare(strict_types=1);

final class Cargo
{
    public const CATEGORIAS = [
        'directivo'      => 'Dirección',
        'docente'        => 'Docentes',
        'administrativo' => 'Personal administrativo',
        'intendencia'    => 'Intendencia',
    ];

    public static function todos(): array
    {
        return Database::all('SELECT * FROM cargos ORDER BY orden, nombre');
    }

    public static function opciones(): array
    {
        $out = [];
        foreach (self::todos() as $c) {
            $out[$c['id']] = $c['nombre'];
        }
        return $out;
    }

    public static function existe(int $id): bool
    {
        return (bool) Database::value('SELECT 1 FROM cargos WHERE id = ?', [$id]);
    }
}
