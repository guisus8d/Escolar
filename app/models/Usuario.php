<?php
declare(strict_types=1);

final class Usuario
{
    private const BASE = 'SELECT u.*, r.nombre AS rol FROM usuarios u JOIN roles r ON r.id = u.rol_id';

    public static function find(int $id): ?array
    {
        return Database::one(self::BASE . ' WHERE u.id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::one(self::BASE . ' WHERE u.email = ?', [mb_strtolower(trim($email))]);
    }

    public static function todos(): array
    {
        return Database::all(self::BASE . ' ORDER BY u.nombre');
    }

    public static function contar(): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM usuarios');
    }

    public static function contarAdminsActivos(?int $excepto = null): int
    {
        return (int) Database::value(
            "SELECT COUNT(*) FROM usuarios u JOIN roles r ON r.id = u.rol_id
             WHERE r.nombre = 'administrador' AND u.activo = 1 AND u.id <> ?",
            [$excepto ?? 0]
        );
    }

    public static function roles(): array
    {
        return Database::all('SELECT id, nombre, descripcion FROM roles ORDER BY id');
    }

    public static function emailExiste(string $email, ?int $excepto = null): bool
    {
        return (bool) Database::value('SELECT 1 FROM usuarios WHERE email = ? AND id <> ?', [mb_strtolower(trim($email)), $excepto ?? 0]);
    }

    public static function crear(array $d): int
    {
        return Database::insert(
            'INSERT INTO usuarios (rol_id, nombre, email, password_hash, activo) VALUES (?, ?, ?, ?, ?)',
            [$d['rol_id'], $d['nombre'], mb_strtolower(trim($d['email'])), $d['password_hash'], $d['activo'] ?? 1]
        );
    }

    public static function actualizar(int $id, array $d): void
    {
        Database::execute(
            'UPDATE usuarios SET rol_id = ?, nombre = ?, email = ?, activo = ? WHERE id = ?',
            [$d['rol_id'], $d['nombre'], mb_strtolower(trim($d['email'])), $d['activo'], $id]
        );
    }

    public static function cambiarPassword(int $id, string $hash): void
    {
        Database::execute(
            'UPDATE usuarios SET password_hash = ?, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?',
            [$hash, $id]
        );
    }

    public static function eliminar(int $id): void
    {
        Database::execute('DELETE FROM usuarios WHERE id = ?', [$id]);
    }

    public static function registrarAcceso(int $id): void
    {
        Database::execute(
            'UPDATE usuarios SET ultimo_acceso = ?, intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?',
            [date('Y-m-d H:i:s'), $id]
        );
    }

    public static function setIntentos(int $id, int $n): void
    {
        Database::execute('UPDATE usuarios SET intentos_fallidos = ? WHERE id = ?', [$n, $id]);
    }

    public static function bloquear(int $id, string $hasta): void
    {
        Database::execute('UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = ? WHERE id = ?', [$hasta, $id]);
    }
}
