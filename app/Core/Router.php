<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo '404 - Az oldal nem található.';
            return;
        }

        $handler = $this->routes[$method][$path];

        [$controllerClass, $methodName] = $handler;

        $controller = new $controllerClass();

        $controller->$methodName();
    }
}