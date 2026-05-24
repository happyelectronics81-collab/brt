<?php

require __DIR__ . '/../app/bootstrap.php';

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

$router = require __DIR__ . '/../routes.php';

try {
    $router->dispatch(Request::method(), Request::path());
} catch (Throwable $e) {
    if (\App\Core\Config::get('app.debug')) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
        echo "Error: " . $e->getMessage() . "\n\n";
        echo $e->getTraceAsString();
        exit;
    }
    @file_put_contents(BASE_PATH . '/storage/logs/app.log', '[' . date('c') . '] ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n", FILE_APPEND);
    Response::abort(500);
}
