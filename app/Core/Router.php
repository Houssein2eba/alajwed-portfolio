<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

final class Router
{
    private array $routes = [];

    public function __construct(private PDO $database)
    {
    }

    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = \is_string($path) && $path !== '/' ? rtrim($path, '/') : '/';
        $method = strtoupper($method);
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            if ($route['path'] !== $path) {
                continue;
            }

            $allowedMethods[] = $route['method'];
            if ($route['method'] !== $method) {
                continue;
            }

            [$controllerClass, $action] = $route['handler'];
            $controller = new $controllerClass($this->database);
            $controller->{$action}();
            return;
        }

        if ($allowedMethods !== []) {
            header('Allow: ' . implode(', ', array_unique($allowedMethods)));
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        http_response_code(404);
        echo 'Not Found';
    }

    private function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
        ];
    }
}
