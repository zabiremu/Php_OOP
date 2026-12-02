<?php

declare(strict_types=1);

define("BASE_PATH", dirname(__DIR__));

define("APP_PATH", BASE_PATH . "/app");

define("CONFIG_PATH", BASE_PATH . "/config");

define("PUBLIC_PATH", BASE_PATH . "/public");

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$autoload = BASE_PATH . "/vendor/autoload.php";

if(!file_exists($autoload)){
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


