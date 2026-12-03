<?php

declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/controllers/LineController.php';
require_once __DIR__ . '/../app/controllers/MapController.php';
require_once __DIR__ . '/../app/controllers/TicketController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');

$router = new Router($basePath);

$router->get('/', [LineController::class, 'index']);
$router->get('/lines', [LineController::class, 'index']);

$router->get('/map', [MapController::class, 'index']);
$router->get('/api/map/positions', [MapController::class, 'positions']);

$router->get('/tickets', [TicketController::class, 'index']);
$router->get('/tickets/buy/{id}', [TicketController::class, 'buy']);
$router->post('/tickets/confirm', [TicketController::class, 'confirm']);
$router->get('/tickets/{code}', [TicketController::class, 'show']);
$router->post('/tickets/cancel', [TicketController::class, 'cancel']);
$router->post('/tickets/scan', [TicketController::class, 'scan']);
$router->post('/api/tickets', [TicketController::class, 'apiCreate']);
$router->post('/api/tickets/status', [TicketController::class, 'apiStatus']);

$router->post('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/register', [AuthController::class, 'register']);
$router->post('/auth/logout', [AuthController::class, 'logout']);

$router->dispatch(
    $_SERVER['REQUEST_URI'] ?? '/',
    $_SERVER['REQUEST_METHOD'] ?? 'GET'
);