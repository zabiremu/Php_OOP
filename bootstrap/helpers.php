<?php

declare(strict_types=1);

if (!function_exists('env')) {
    /**
     * Get an environment variable value with optional type casting and default fallback.
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null) {
            return $default;
        }

        $value = trim((string) $value);

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        return match (strtolower($value)) {
            'true', '(true)'   => true,
            'false', '(false)' => false,
            'empty', '(empty)' => '',
            'null', '(null)'   => null,
            default            => $value,
        };
    }
}

if (!function_exists('config')) {
    /**
     * Get a configuration value using dot notation (e.g. 'database.mysql.host').
     */
    function config(?string $key = null, mixed $default = null): mixed
    {
        $config = $GLOBALS['config'] ?? [];

        if ($key === null || $key === '') {
            return $config;
        }

        foreach (explode('.', $key) as $segment) {
            if (!is_array($config) || !array_key_exists($segment, $config)) {
                return $default;
            }

            $config = $config[$segment];
        }

        return $config;
    }
}

if (!function_exists('base_path')) {
    /**
     * Get the absolute path relative to the project root.
     */
    function base_path(string $path = ''): string
    {
        $trimmed = ltrim($path, '/\\');

        return $trimmed === '' ? BASE_PATH : BASE_PATH . DIRECTORY_SEPARATOR . $trimmed;
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML special characters for safe view output.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /**
     * Build a URL relative to the application base path.
     */
    function url(string $path = '/'): string
    {
        $normalizedPath = '/' . ltrim($path, '/');

        if (PHP_SAPI === 'cli') {
            return $normalizedPath;
        }

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(dirname($scriptName), '/');

        if ($base === 'public' || str_ends_with($base, '/public')) {
            $base = substr($base, 0, -7);
        }

        return ($base === '' || $base === '.') ? $normalizedPath : $base . $normalizedPath;
    }
}

if (!function_exists('asset')) {
    /**
     * Build a public URL for an asset inside public/assets.
     */
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('view')) {
    /**
     * Render a PHP view template from resources/views, optionally wrapped in a layout.
     *
     * @param array<string, mixed> $data
     */
    function view(string $template, array $data = [], ?string $layout = null): string
    {
        $renderFile = static function (string $name, array $vars): string {
            $normalized = str_replace('.', '/', $name);
            $viewFile = VIEWS_PATH . '/' . ltrim($normalized, '/') . '.php';

            if (!is_file($viewFile)) {
                throw new RuntimeException("View file not found: {$viewFile}");
            }

            extract($vars, EXTR_SKIP);

            ob_start();
            require $viewFile;

            return (string) ob_get_clean();
        };

        $content = $renderFile($template, $data);

        if ($layout !== null) {
            return $renderFile($layout, array_merge($data, ['content' => $content]));
        }

        return $content;
    }
}

if (!function_exists('partial')) {
    /**
     * Render a partial view template from resources/views without a layout.
     *
     * @param array<string, mixed> $data
     */
    function partial(string $template, array $data = []): string
    {
        return view($template, $data);
    }
}


if (!function_exists('storage_path')) {
    /**
     * Get the absolute path inside the storage directory.
     */
    function storage_path(string $path = ''): string
    {
        $base = defined('STORAGE_PATH') ? STORAGE_PATH : base_path('storage');
        $trimmed = ltrim($path, '/\\');

        return $trimmed === '' ? $base : $base . DIRECTORY_SEPARATOR . $trimmed;
    }
}

if (!function_exists('logger')) {
    /**
     * Write a log message or return a Logger instance.
     *
     * @param array<string, mixed> $context
     */
    function logger(?string $message = null, array $context = [], string $level = 'info', ?string $fileName = null): \App\Core\Logger|bool
    {
        $log = new \App\Core\Logger($fileName);

        if ($message === null) {
            return $log;
        }

        return $log->log($level, $message, $context);
    }
}
