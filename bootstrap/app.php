<?php

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->load();

// Application Configuration
$config = require BASE_PATH . '/config/app.php';

// Timezone
date_default_timezone_set($config['timezone']);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require BASE_PATH . '/routes/web.php';