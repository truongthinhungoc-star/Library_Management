<?php

// Cho phép chạy bằng PHP built-in server: php -S localhost:8000 -t public public/index.php
if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $file = __DIR__ . $path;

    if ($path !== '/' && is_file($file)) {
        return false;
    }
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\AuthController;
use Core\Middleware;
use Core\Router;

Middleware::startSession();

$router = new Router();

// Trang chủ (yêu cầu đăng nhập)
$router->get('/', function (): void {
    Middleware::redirect(!empty($_SESSION['user_id']) ? 'home' : 'login');
});
$router->get('/home', [AuthController::class, 'index']);//http://localhost:8000/home

// Đăng nhập / đăng xuất
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->dispatch();
