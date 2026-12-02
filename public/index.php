<?php

declare(strict_types=1);

use App\Core\Router;

require_once dirname(__DIR__) . '/bootstrap/bootstrap.php';

$router = new Router();

$webRoutes = ROUTES_PATH . '/web.php';
if (is_file($webRoutes)) {
    require $webRoutes;
}

echo $router->dispatch(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $_SERVER['REQUEST_URI'] ?? '/'
);
