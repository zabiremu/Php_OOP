<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Router
{
    /** @var array<string, array<string, callable|array{0: class-string, 1: string}>> */
    private array $routes = [];

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function get(string $uri, callable|array $handler): self
    {
        return $this->addRoute('GET', $uri, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function post(string $uri, callable|array $handler): self
    {
        return $this->addRoute('POST', $uri, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function put(string $uri, callable|array $handler): self
    {
        return $this->addRoute('PUT', $uri, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function delete(string $uri, callable|array $handler): self
    {
        return $this->addRoute('DELETE', $uri, $handler);
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     */
    public function addRoute(string $method, string $uri, callable|array $handler): self
    {
        $this->routes[strtoupper($method)][$this->normalizeUri($uri)] = $handler;

        return $this;
    }

    public function dispatch(string $method, string $uri): string
    {
        $method = strtoupper($method);
        $path = $this->normalizeUri($this->stripBasePath((string) parse_url($uri, PHP_URL_PATH)));

        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = '#^' . preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $route) . '$#';

            if (!preg_match($pattern, $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, static fn ($key) => is_string($key), ARRAY_FILTER_USE_KEY);

            return (string) $this->invokeHandler($handler, $params);
        }

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code(404);
        }

        if (is_file(VIEWS_PATH . '/errors/404.php')) {
            $layout = is_file(VIEWS_PATH . '/layouts/app.php') ? 'layouts.app' : null;
            return view('errors.404', ['uri' => $path, 'title' => '404 Not Found'], $layout);
        }

        return '404 Not Found';
    }

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     * @param array<string, string> $params
     */
    private function invokeHandler(callable|array $handler, array $params): mixed
    {
        if (is_array($handler)) {
            [$class, $action] = $handler;

            if (!class_exists($class)) {
                throw new RuntimeException("Controller class not found: {$class}");
            }

            $instance = new $class();

            if (!method_exists($instance, $action)) {
                throw new RuntimeException("Controller method not found: {$class}::{$action}()");
            }

            return $instance->$action(...array_values($params));
        }

        return $handler(...array_values($params));
    }

    private function normalizeUri(string $uri): string
    {
        $trimmed = '/' . trim($uri, '/');

        return $trimmed === '' ? '/' : $trimmed;
    }

    private function stripBasePath(string $path): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        if ($baseDir !== '' && $baseDir !== '/' && str_starts_with($path, $baseDir)) {
            $path = substr($path, strlen($baseDir));
        }

        // Handle /PhpOOP/public prefix when served from subdirectory root
        $projectFolder = '/' . basename(BASE_PATH);
        if (str_starts_with($path, $projectFolder)) {
            $path = substr($path, strlen($projectFolder));
        }

        return $path === '' ? '/' : $path;
    }
}
