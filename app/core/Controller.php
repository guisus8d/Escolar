<?php
declare(strict_types=1);

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'public'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        redirect($path);
    }

    protected function post(string $key): string
    {
        return trim((string) ($_POST[$key] ?? ''));
    }

    protected function flag(string $key): int
    {
        return isset($_POST[$key]) && $_POST[$key] !== '' && $_POST[$key] !== '0' ? 1 : 0;
    }

    /** Cadena vacía -> null (para columnas opcionales). */
    protected function nullable(string $value): ?string
    {
        return $value === '' ? null : $value;
    }

    protected function ok(string $message): void
    {
        Flash::set('ok', $message);
    }

    protected function fail(string $backTo, array $errors, array $old = []): never
    {
        unset($old['password'], $old['password_confirmation'], $old['_token']);
        Flash::set('errors', $errors);
        Flash::set('old', $old);
        redirect($backTo);
    }

    protected function notFound(): never
    {
        http_response_code(404);
        View::render('errors/404', ['titulo' => 'Página no encontrada'], 'public');
        exit;
    }
}
