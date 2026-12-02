<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Logger
{
    private string $logFile;

    public function __construct(?string $fileName = null)
    {
        $logsDir = defined('LOGS_PATH') ? LOGS_PATH : base_path('storage/logs');
        $defaultFile = (string) config('logging.file', 'app.log');
        $file = ltrim((string) ($fileName ?? $defaultFile), '/\\');

        $this->logFile = rtrim($logsDir, '/\\') . DIRECTORY_SEPARATOR . $file;
    }

    public function getLogFile(): string
    {
        return $this->logFile;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function log(string $level, string $message, array $context = []): bool
    {
        $dir = dirname($this->logFile);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Unable to create log directory: {$dir}");
        }

        $timestamp = date('Y-m-d H:i:s');
        $levelUpper = strtoupper($level);
        $contextString = $context !== []
            ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : '';

        $line = "[{$timestamp}] [{$levelUpper}] {$message}{$contextString}" . PHP_EOL;

        return file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX) !== false;
    }

    /** @param array<string, mixed> $context */
    public function info(string $message, array $context = []): bool
    {
        return $this->log('info', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public function warning(string $message, array $context = []): bool
    {
        return $this->log('warning', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public function error(string $message, array $context = []): bool
    {
        return $this->log('error', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public function debug(string $message, array $context = []): bool
    {
        return $this->log('debug', $message, $context);
    }
}
