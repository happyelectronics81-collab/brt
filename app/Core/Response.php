<?php

namespace App\Core;

class Response
{
    public static function redirect(string $path, int $status = 302): never
    {
        if (!preg_match('~^https?://~', $path)) {
            $path = '/' . ltrim($path, '/');
        }
        header('Location: ' . $path, true, $status);
        exit;
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function html(string $html, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }

    public static function abort(int $status, string $message = ''): never
    {
        http_response_code($status);
        $view = match ($status) {
            403 => '403',
            404 => '404',
            default => '500',
        };
        echo View::render('errors/' . $view, ['message' => $message]);
        exit;
    }
}
