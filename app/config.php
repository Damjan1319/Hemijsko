<?php

declare(strict_types=1);

// App configuration
const APP_NAME = 'Ratarnik';
const APP_ENV = 'local';

// Database configuration (adjust for your local XAMPP)
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'ratarnik';
const DB_USER = 'root';
const DB_PASS = '';

// Base paths
define('BASE_PATH', dirname(__DIR__));

define('VIEW_PATH', BASE_PATH . '/app/views');

define('PUBLIC_PATH', BASE_PATH . '/public');

// Base URL helper (best-effort)
function base_url(string $path = ''): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(str_replace('index.php', '', $_SERVER['SCRIPT_NAME'] ?? '/'), '/');
    $base = rtrim($scheme . '://' . $host . $scriptDir, '/');
    if ($path === '') {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

// Session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
} 