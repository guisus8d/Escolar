<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        Session::start();
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verify(): bool
    {
        Session::start();
        $sent = (string) ($_POST['_token'] ?? '');
        $real = (string) ($_SESSION['_csrf'] ?? '');
        return $real !== '' && hash_equals($real, $sent);
    }
}
