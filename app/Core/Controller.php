<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    /**
     * @param array<string, mixed> $data
     */
    protected function view(
        string $template,
        array $data = [],
        int $status = 200,
        ?string $layout = 'layouts.app'
    ): string {
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code($status);
            header('Content-Type: text/html; charset=UTF-8');
        }

        return view($template, $data, $layout);
    }

    protected function json(mixed $data, int $status = 200): string
    {
        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=UTF-8');
        }

        return (string) json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
