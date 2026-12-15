<?php

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/Helpers/functions.php';

load_env(base_path('.env'));

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = base_path('app/' . str_replace('\\', '/', $relative) . '.php');
    if (is_file($file)) {
        require_once $file;
    }
});

$appConfig = require base_path('config/app.php');
date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

$router = new \App\Helpers\Router();
require base_path('routes/web.php');

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', current_route());
