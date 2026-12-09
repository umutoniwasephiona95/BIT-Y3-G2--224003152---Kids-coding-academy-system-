<?php
namespace App\Controllers;

use App\Support\{Auth, Csrf, View};

abstract class Controller
{
    protected function redirect(string $route, array $params = []): never
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function render(string $view, array $data = [], int $status = 200): void
    {
        View::render($view, $data, $status);
    }

    protected function forbidden(): never
    {
        View::render('errors/error', ['title' => 'Forbidden', 'code' => 403, 'message' => 'You do not have permission to do that.'], 403);
        exit;
    }

    protected function notFound(): never
    {
        View::render('errors/error', ['title' => 'Not found', 'code' => 404, 'message' => 'That page or record does not exist.'], 404);
        exit;
    }

    /** Every state-changing form request must pass this. */
    protected function requireCsrf(): void
    {
        if (!Csrf::verify()) {
            View::render('errors/error', ['title' => 'Request rejected', 'code' => 403,
                'message' => 'Your form expired or was invalid. Go back, refresh the page and try again.'], 403);
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        if (!Auth::isAdmin()) $this->forbidden();
    }

    protected function id(string $key = 'id', array $src = null): int
    {
        $src ??= $_GET;
        return isset($src[$key]) && ctype_digit((string) $src[$key]) ? (int) $src[$key] : 0;
    }

    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }
}