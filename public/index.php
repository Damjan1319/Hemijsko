<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../routes.php';

$route = $_GET['r'] ?? 'dashboard';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    dispatch($route, $method);
} catch (Throwable $e) {
    if (APP_ENV !== 'production') {
        http_response_code(500);
        echo '<pre>' . e($e->getMessage() . "\n\n" . $e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        echo 'Došlo je do greške.';
    }
} 