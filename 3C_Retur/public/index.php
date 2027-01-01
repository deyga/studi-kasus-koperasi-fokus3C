<?php
require __DIR__ . '/../vendor/autoload.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// File statis (CSS/JS) dilayani langsung oleh server bawaan PHP
if ($path !== '/' && is_file(__DIR__ . $path)) {
    return false;
}

$routes = [
    'POST /api/auth/login'   => 'login',
    'POST /api/auth/refresh' => 'refresh',
    'POST /api/auth/logout'  => 'logout',
    'GET /api/auth/me'       => 'me',
];

try {
    $action = $routes[$_SERVER['REQUEST_METHOD'] . ' ' . $path] ?? null;
    if ($action === null) {
        throw new HttpException(404, 'Endpoint tidak ditemukan');
    }
    (new AuthHandler())->$action();
} catch (HttpException $e) {
    Response::json($e->status, ['message' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log((string) $e);
    Response::json(500, ['message' => 'Terjadi kesalahan pada server']);
}
