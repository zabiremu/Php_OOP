<?php

// declare(strict_types=1);

define("BASE_PATH", dirname(__DIR__));

$base_path =str_replace('src', '', BASE_PATH);

define("APP_PATH", $base_path . "/src/App");

define("CONFIG_PATH", $base_path . "/src/Config");

define("PUBLIC_PATH", $base_path . "/public");

date_default_timezone_set("Asia/Dhaka");

error_reporting(E_ALL);

ini_set("display_errors", "1");

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$autoload = $base_path . "vendor/autoload.php";

if(!file_exists($autoload)){
   require_once $autoload;
}

$appConfig = CONFIG_PATH;
echo $appConfig;    
// spl_autoload_register(function ($class) {
//     $class = str_replace('\\', '/', $class);
//     $file = APP_PATH . '/' . $class . '.php';

//     if (file_exists($file)) {
//         require_once $file;
//     }
// });


// if (file_exists($appConfig)) {
//     $GLOBALS['config'] = require $appConfig;
// }
