<?php

declare(strict_types=1);

namespace App\Helpers;

class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(string $method, string $path, array|callable $handler): void
    {
        $normalized = '/' . trim($path, '/');
        $this->routes[$method][$normalized] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $normalized = '/' . trim($uri, '/');
        $handler = $this->routes[$method][$normalized] ?? $this->routes['GET'][$normalized] ?? null;

        if (!$handler) {
            http_response_code(404);
            View::render('layouts/error', [
                'pageTitle' => 'Page Not Found',
                'code' => 404,
                'message' => 'The page you requested could not be found.',
            ], null);
            return;
        }

        if (is_array($handler)) {
            [$controllerClass, $action] = $handler;
            $controller = new $controllerClass();
            $controller->$action();
            return;
        }

        $handler();
    }
}
