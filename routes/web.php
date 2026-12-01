<?php

use App\Controllers\HomeController;
use App\Controllers\DashboardController;
use App\Controllers\AuthController;

$routes = [
    'GET' => [
        '/' => [HomeController::class, 'index', true],
    ]
];