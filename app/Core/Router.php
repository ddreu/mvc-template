<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method: string, path: string, handler: mixed, middleware: array<int, string>}> */
    private array $routes = [];

    public function get(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, mixed $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = $this->normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method) || $route['path'] !== $path) {
                continue;
            }

            foreach ($route['middleware'] as $middlewareClass) {
                if (is_string($middlewareClass) && class_exists($middlewareClass) && method_exists($middlewareClass, 'handle')) {
                    $middlewareClass::handle();
                }
            }

            $handler = $route['handler'];

            if (is_callable($handler)) {
                $handler();
                return;
            }

            if (is_array($handler) && isset($handler[0], $handler[1])) {
                [$class, $action] = $handler;
                $instance = new $class();
                $instance->$action();
                return;
            }
        }

        http_response_code(404);
        \App\Core\View::render('errors/404', ['title' => 'Not Found'], 'main', 404);
    }

    private function add(string $method, string $path, mixed $handler, array $middleware = []): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->cleanPath($path),
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    private function normalizePath(string $uri): string
    {
        $requestPath = parse_url($uri, PHP_URL_PATH) ?: '/';
        $base = (string) config('base_url', '');

        if ($base !== '' && str_starts_with($requestPath, $base)) {
            $requestPath = substr($requestPath, strlen($base));
            $requestPath = $requestPath === '' ? '/' : $requestPath;
        }

        return $this->cleanPath($requestPath);
    }

    private function cleanPath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        return $path !== '/' ? rtrim($path, '/') : '/';
    }
}
