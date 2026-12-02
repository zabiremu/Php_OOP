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
