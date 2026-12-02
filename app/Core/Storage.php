<?php

declare(strict_types=1);

namespace App\Core;

use InvalidArgumentException;
use RuntimeException;

class Storage
{
    private string $basePath;

    public function __construct(?string $basePath = null)
    {
        $root = $basePath ?? (defined('STORAGE_PATH') ? STORAGE_PATH . '/app' : base_path('storage/app'));
        $this->basePath = rtrim($root, '/\\');
    }

    public function path(string $relativePath = ''): string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');

        if ($clean === '') {
            return $this->basePath;
        }

        foreach (explode('/', $clean) as $segment) {
            if ($segment === '..') {
                throw new InvalidArgumentException("Invalid storage path: {$relativePath}");
            }
        }

        return $this->basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    }

    public function put(string $relativePath, string $contents): bool
    {
        $fullPath = $this->path($relativePath);
        $dir = dirname($fullPath);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Unable to create storage directory: {$dir}");
        }

        return file_put_contents($fullPath, $contents, LOCK_EX) !== false;
    }

    public function append(string $relativePath, string $contents): bool
    {
        $fullPath = $this->path($relativePath);
        $dir = dirname($fullPath);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Unable to create storage directory: {$dir}");
        }

        return file_put_contents($fullPath, $contents, FILE_APPEND | LOCK_EX) !== false;
    }

    public function get(string $relativePath): ?string
    {
        $fullPath = $this->path($relativePath);

        if (!is_file($fullPath)) {
            return null;
        }

        $content = file_get_contents($fullPath);

        return $content === false ? null : $content;
    }

    public function exists(string $relativePath): bool
    {
        return is_file($this->path($relativePath));
    }

    public function delete(string $relativePath): bool
    {
        $fullPath = $this->path($relativePath);

        if (!is_file($fullPath)) {
            return false;
        }

        return unlink($fullPath);
    }
}
