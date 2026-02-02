<?php

declare(strict_types=1);

$config = require __DIR__ . '/../app/bootstrap.php';

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\CompanyController;
use App\Controllers\MeetingController;

$router = new Router($config);

$router->get('/', [CompanyController::class, 'index']);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/companies/create', [CompanyController::class, 'showCreate']);
$router->post('/companies/create', [CompanyController::class, 'create']);
$router->get('/companies/{id}', [CompanyController::class, 'show']);

$router->get('/meetings/create', [MeetingController::class, 'showCreate']);
$router->post('/meetings/create', [MeetingController::class, 'create']);

$router->post('/meetings/{id}/cancel', [MeetingController::class, 'cancel']);
$router->post('/meetings/{id}/complete', [MeetingController::class, 'complete']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
