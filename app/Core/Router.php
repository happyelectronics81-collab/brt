<?php

namespace App\Core;

class Router
{
    /** @var array<int,array{method:string,pattern:string,regex:string,params:array<int,string>,handler:array{class:string,method:string},middlewares:array<int,string>}> */
    private array $routes = [];

    public function get(string $path, array $handler, array $middlewares = []): self
    {
        return $this->add('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, array $handler, array $middlewares = []): self
    {
        return $this->add('POST', $path, $handler, $middlewares);
    }

    public function any(string $path, array $handler, array $middlewares = []): self
    {
        foreach (['GET', 'POST'] as $m) {
            $this->add($m, $path, $handler, $middlewares);
        }
        return $this;
    }

    private function add(string $method, string $path, array $handler, array $middlewares): self
    {
        $params = [];
        $regex = preg_replace_callback('~\{(\w+)\}~', function ($m) use (&$params) {
            $params[] = $m[1];
            return '([^/]+)';
        }, $path);
        $this->routes[] = [
            'method'      => $method,
            'pattern'     => $path,
            'regex'       => '~^' . $regex . '$~',
            'params'      => $params,
            'handler'     => ['class' => $handler[0], 'method' => $handler[1]],
            'middlewares' => $middlewares,
        ];
        return $this;
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $args = array_combine($route['params'], $matches);

            foreach ($route['middlewares'] as $mw) {
                self::runMiddleware($mw);
            }

            $class  = $route['handler']['class'];
            $action = $route['handler']['method'];
            $controller = new $class();
            $controller->$action(...array_values($args));
            return;
        }
        Response::abort(404);
    }

    private static function runMiddleware(string $name): void
    {
        switch ($name) {
            case 'auth':
                if (!Auth::check()) {
                    Session::flash('warning', 'Please log in to continue.');
                    Session::set('_intended', Request::path());
                    Response::redirect('/login');
                }
                break;
            case 'guest':
                if (Auth::check()) {
                    Response::redirect(Auth::isAdmin() ? '/admin' : '/');
                }
                break;
            case 'admin':
                if (!Auth::check()) {
                    Session::set('_intended', Request::path());
                    Response::redirect('/login');
                }
                if (!Auth::isAdmin()) {
                    Response::abort(403, 'Admin access required.');
                }
                break;
            case 'csrf':
                if (Request::isPost() && !Csrf::check((string) Request::post('_csrf', ''))) {
                    Response::abort(419, 'CSRF token mismatch.');
                }
                break;
        }
    }
}
