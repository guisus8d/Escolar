<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];
    private static string $current = '/';

    public static function currentPath(): string
    {
        return self::$current;
    }

    public static function requestPath(string $uri): string
    {
        $path = rawurldecode((string) parse_url($uri, PHP_URL_PATH));
        $base = (string) Config::get('app.base_path');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        return '/' . trim($path, '/');
    }

    public function get(string $pattern, string $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, string $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    private function add(string $method, string $pattern, string $handler, array $middleware): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
        $this->routes[] = compact('method', 'regex', 'handler', 'middleware');
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = self::requestPath($uri);
        self::$current = $path;
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method || !preg_match($route['regex'], $path, $m)) {
                continue;
            }
            if ($method === 'POST' && !Csrf::verify()) {
                http_response_code(419);
                View::render('errors/csrf', ['titulo' => 'Sesión expirada'], 'error');
                return;
            }
            foreach ($route['middleware'] as $mw) {
                match ($mw) {
                    'auth'  => Auth::requireLogin(),
                    'admin' => Auth::requireRole('administrador'),
                };
            }
            $params = [];
            foreach ($m as $key => $value) {
                if (is_string($key)) {
                    $params[] = $key === 'id' ? (int) $value : $value;
                }
            }
            [$class, $action] = explode('@', $route['handler']);
            (new $class())->$action(...$params);
            return;
        }

        http_response_code(404);
        View::render('errors/404', ['titulo' => 'Página no encontrada'], 'public');
    }
}
