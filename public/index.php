<?php

use App\Middleware\AuthMiddleware;

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/bootstrap/app.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$route = null;
$params = [];

foreach ($routes[$method] ?? [] as $path => $handler) {
    $pattern = preg_replace(
        '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
        '(?P<$1>[^/]+)',
        $path
    );

    if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
        $route = $handler;

        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }

        break;
    }
}

if ($route === null) {
    http_response_code(404);
    exit('404 - Page Not Found');
}

// بررسی احراز هویت
if (($route[2] ?? false) && !AuthMiddleware::handle()) {
    redirect('/login');
}

// اجرای Controller
[$controller, $action] = $route;

$instance = new $controller();

$instance->$action(...array_values($params));