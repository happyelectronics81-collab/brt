<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'site'): string
    {
        $data['_flashes'] = Session::takeFlashes();
        $data['_csrf']    = Csrf::token();
        $data['_user']    = Auth::user();

        $content = self::renderRaw($view, $data);

        if ($layout === '' || $layout === null) {
            return $content;
        }

        $data['_content'] = $content;
        return self::renderRaw('layouts/' . $layout, $data);
    }

    public static function renderRaw(string $view, array $data = []): string
    {
        $path = BASE_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException('View not found: ' . $view);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }

    public static function partial(string $name, array $data = []): string
    {
        return self::renderRaw('partials/' . $name, $data);
    }
}
