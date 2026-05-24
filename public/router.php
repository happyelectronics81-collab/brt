<?php
// Router for PHP built-in dev server. Forwards everything that isn't a real
// static file under public/ to public/index.php so that paths with dots
// (e.g. signed download tokens) route correctly.

$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;

if ($uri !== '/' && is_file($file)) {
    return false; // serve the static file as-is
}

require __DIR__ . '/index.php';
