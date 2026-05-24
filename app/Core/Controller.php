<?php

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'site'): never
    {
        Response::html(View::render($view, $data, $layout));
    }

    protected function adminView(string $view, array $data = []): never
    {
        $this->view($view, $data, 'admin');
    }

    protected function redirect(string $path, int $status = 302): never
    {
        Response::redirect($path, $status);
    }

    protected function back(string $fallback = '/'): never
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? $fallback;
        Response::redirect($ref);
    }

    protected function json(mixed $data, int $status = 200): never
    {
        Response::json($data, $status);
    }
}
