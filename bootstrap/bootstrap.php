<?php

declare(strict_types=1);

define("BASE_PATH", dirname(__DIR__));

define("APP_PATH", BASE_PATH . "/app");

define("CONFIG_PATH", BASE_PATH . "/config");

define("PUBLIC_PATH", BASE_PATH . "/public");

$envFile = BASE_PATH . "/.env";

if (is_file($envFile)) {
    if (!is_readable($envFile)) {
        throw new RuntimeException("Environment file is not readable: " . $envFile);
    }

    $envValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);


    if ($envValues === false) {
        throw new RuntimeException("Unable to parse the environment file: " . $envFile);
    }
    foreach ($envValues as $name => $value) {
        if (!is_string($value)) {
            throw new RuntimeException("Invalid environment value for: " . $name);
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
        putenv($name . "=" . $value);
    }
}

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$autoload = BASE_PATH . "/vendor/autoload.php";

if (is_file($autoload)) {
    require_once $autoload;
}

$appConfig = CONFIG_PATH . "/config.php"; 
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $file = APP_PATH . '/' . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

if (file_exists($appConfig)) {
    $GLOBALS['config'] = require $appConfig;
}


