<?php

declare(strict_types=1);

// 1. Path Constants
defined('BASE_PATH')      || define('BASE_PATH', dirname(__DIR__));
defined('APP_PATH')       || define('APP_PATH', BASE_PATH . '/app');
defined('CONFIG_PATH')    || define('CONFIG_PATH', BASE_PATH . '/config');
defined('PUBLIC_PATH')    || define('PUBLIC_PATH', BASE_PATH . '/public');
defined('RESOURCES_PATH') || define('RESOURCES_PATH', BASE_PATH . '/resources');
defined('VIEWS_PATH')     || define('VIEWS_PATH', RESOURCES_PATH . '/views');
defined('ROUTES_PATH')    || define('ROUTES_PATH', BASE_PATH . '/routes');
defined('STORAGE_PATH')   || define('STORAGE_PATH', BASE_PATH . '/storage');
defined('LOGS_PATH')      || define('LOGS_PATH', STORAGE_PATH . '/logs');

// 2. Load Helpers (env(), config(), view(), e(), base_path())
require_once __DIR__ . '/helpers.php';

// 3. Load .env into $_ENV, $_SERVER, and getenv()
$envFile = BASE_PATH . '/.env';

if (is_file($envFile)) {
    if (!is_readable($envFile)) {
        throw new RuntimeException('Environment file is not readable: ' . $envFile);
    }

    $envValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);

    if ($envValues === false) {
        throw new RuntimeException('Unable to parse the environment file: ' . $envFile);
    }

    foreach ($envValues as $name => $value) {
        if (!is_string($value)) {
            throw new RuntimeException('Invalid environment value for: ' . $name);
        }

        if (
            getenv($name) !== false
            || array_key_exists($name, $_ENV)
            || array_key_exists($name, $_SERVER)
        ) {
            continue;
        }

        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
        putenv($name . '=' . $value);
    }
}

// 4. Start Session (for HTTP requests)
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 5. Load Composer & App Folder Autoloader (PSR-4: App\ -> app/)
$autoload = BASE_PATH . '/vendor/autoload.php';

if (is_file($autoload)) {
    require_once $autoload;
}

spl_autoload_register(static function (string $class): void {
    $relativeClass = str_starts_with($class, 'App\\')
        ? substr($class, 4)
        : $class;

    $file = APP_PATH . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// 6. Load Application Config & Runtime Defaults
$appConfig = CONFIG_PATH . '/config.php';

if (is_file($appConfig)) {
    $GLOBALS['config'] = require $appConfig;
}

date_default_timezone_set((string) config('timezone', 'UTC'));

if (is_dir(LOGS_PATH) && is_writable(LOGS_PATH)) {
    ini_set('log_errors', '1');
    ini_set('error_log', LOGS_PATH . '/php_errors.log');
}
