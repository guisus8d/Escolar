<?php
declare(strict_types=1);

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'public'): void
    {
        $content = self::capture($view, $data);
        if ($layout === null) {
            echo $content;
            return;
        }
        echo self::capture('layouts/' . $layout, $data + ['content' => $content]);
    }

    public static function capture(string $__view, array $__data = []): string
    {
        extract($__data, EXTR_SKIP);
        ob_start();
        require ROOT . '/app/views/' . $__view . '.php';
        return (string) ob_get_clean();
    }

    public static function partial(string $name, array $data = []): void
    {
        echo self::capture('partials/' . $name, $data);
    }
}
