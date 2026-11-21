<?php
declare(strict_types=1);

final class Auth
{
    private const MAX_FAILS = 5;
    private const LOCK_MINUTES = 10;

    private static ?array $user = null;
    private static bool $loaded = false;
    private static ?string $dummyHash = null;

    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$user;
        }
        self::$loaded = true;
        if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION['uid'])) {
            return null;
        }
        $maxIdle = (int) Config::get('app.session_minutes') * 60;
        if (time() - (int) ($_SESSION['last'] ?? 0) > $maxIdle) {
            self::destroy();
            return null;
        }
        $user = Usuario::find((int) $_SESSION['uid']);
        if (!$user || !(int) $user['activo']) {
            self::destroy();
            return null;
        }
        $_SESSION['last'] = time();
        return self::$user = $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['rol'] ?? '') === 'administrador';
    }

    /** @return array{0:bool,1:string} */
    public static function attempt(string $email, string $password): array
    {
        $u = Usuario::findByEmail($email);
        self::$dummyHash ??= password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $hash = $u['password_hash'] ?? self::$dummyHash;
        $valid = password_verify($password, $hash); // siempre se verifica: tiempo constante

        if ($u && self::isLocked($u)) {
            return [false, 'Cuenta bloqueada temporalmente por intentos fallidos. Intenta de nuevo en unos minutos.'];
        }
        if (!$u || !$valid || !(int) $u['activo']) {
            if ($u) {
                self::registerFailure($u);
            }
            return [false, 'Correo o contraseña incorrectos.'];
        }
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            Usuario::cambiarPassword((int) $u['id'], password_hash($password, PASSWORD_DEFAULT));
        }
        Usuario::registrarAcceso((int) $u['id']);
        Session::start();
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $u['id'];
        $_SESSION['last'] = time();
        self::$loaded = false;
        return [true, ''];
    }

    public static function logout(): void
    {
        self::destroy();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('error', 'Inicia sesión para continuar.');
            redirect('/admin/login');
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if ((self::user()['rol'] ?? '') !== $role) {
            http_response_code(403);
            View::render('errors/403', ['titulo' => 'Acceso restringido'], 'admin');
            exit;
        }
    }

    private static function isLocked(array $u): bool
    {
        return !empty($u['bloqueado_hasta']) && strtotime((string) $u['bloqueado_hasta']) > time();
    }

    private static function registerFailure(array $u): void
    {
        $fails = (int) $u['intentos_fallidos'] + 1;
        if ($fails >= self::MAX_FAILS) {
            Usuario::bloquear((int) $u['id'], date('Y-m-d H:i:s', time() + self::LOCK_MINUTES * 60));
        } else {
            Usuario::setIntentos((int) $u['id'], $fails);
        }
    }

    private static function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        self::$user = null;
        self::$loaded = true;
    }
}
