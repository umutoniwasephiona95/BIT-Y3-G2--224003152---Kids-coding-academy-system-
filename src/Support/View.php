<?php
namespace App\Support;

final class View
{
    public static function render(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        extract($data, EXTR_SKIP);
        $base = dirname(__DIR__) . '/Views/';
        ob_start();
        require $base . $view . '.php';
        $content = ob_get_clean();
        $title = $title ?? 'Kids Coding Academy';
        require $base . 'layout/main.php';
    }
}