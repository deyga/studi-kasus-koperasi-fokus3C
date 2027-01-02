<?php
require __DIR__ . '/../vendor/autoload.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// File statis (CSS/JS) dilayani langsung oleh server bawaan PHP
if ($path !== '/' && is_file(__DIR__ . $path)) {
    return false;
}

$routes = [
    ['POST',   '/api/auth/login',     AuthHandler::class,    'login'],
    ['POST',   '/api/auth/refresh',   AuthHandler::class,    'refresh'],
    ['POST',   '/api/auth/logout',    AuthHandler::class,    'logout'],
    ['GET',    '/api/auth/me',        AuthHandler::class,    'me'],
    ['GET',    '/api/products',       ProductHandler::class, 'index'],
    ['POST',   '/api/products',       ProductHandler::class, 'store'],
    ['GET',    '/api/products/(\d+)', ProductHandler::class, 'show'],
    ['PUT',    '/api/products/(\d+)', ProductHandler::class, 'update'],
    ['DELETE', '/api/products/(\d+)', ProductHandler::class, 'destroy'],
    ['GET',    '/api/stocks',         StockHandler::class,   'index'],
];

try {
    foreach ($routes as [$method, $pattern, $class, $action]) {
        if ($_SERVER['REQUEST_METHOD'] === $method && preg_match('#^' . $pattern . '$#', $path, $match)) {
            (new $class())->$action(...array_map('intval', array_slice($match, 1)));
            exit;
        }
    }
    throw new HttpException(404, 'Endpoint tidak ditemukan');
} catch (HttpException $e) {
    Response::json($e->status, ['message' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log((string) $e);
    Response::json(500, ['message' => 'Terjadi kesalahan pada server']);
}
