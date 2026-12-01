<?php

use App\Controllers\HomeController;
use App\Controllers\UserController;

$routes = [
    'GET' => [
    '/' => [HomeController::class, 'index'],
    '/users' => [UserController::class, 'index'],
    '/users/create' => [UserController::class, 'create'],
    '/users/{id}/{i}' => [UserController::class, 'show'],
],

'POST' => [
    '/users/store' => [UserController::class, 'store'],
],
];