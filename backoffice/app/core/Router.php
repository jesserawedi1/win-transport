<?php

declare(strict_types=1);

final class Router
{
    private string $basePath;
    private array $routes = [];

    public function __construct(?string $basePath = null)
    {
        if ($basePath !== null) {
            $this->basePath = ($basePath === '/' || $basePath === '.') ? '' : rtrim($basePath, '/');
        } elseif (defined('BASE_URL')) {
            $parsed = parse_url((string) BASE_URL, PHP_URL_PATH) ?: (string) BASE_URL;
            $this->basePath = ($parsed === '/' || $parsed === '.') ? '' : rtrim($parsed, '/');
        } else {
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            $this->basePath = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
        }

        $this->registerDefaultRoutes();
    }

    public function get(string $pattern, array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function registerDefaultRoutes(): void
    {
        $this->get('/', [DashboardController::class, 'index']);
        $this->get('/dashboard', [DashboardController::class, 'index']);

        $this->get('/login', [AuthController::class, 'showLogin']);
        $this->post('/login', [AuthController::class, 'login']);
        $this->post('/logout', [AuthController::class, 'logout']);

        $this->get('/lines', [LineController::class, 'index']);
        $this->get('/lines/create', [LineController::class, 'createForm']);
        $this->post('/lines/store', [LineController::class, 'store']);
        $this->get('/lines/{id}/edit', [LineController::class, 'editForm']);
        $this->post('/lines/{id}/update', [LineController::class, 'update']);
        $this->post('/lines/status', [LineController::class, 'status']);
        $this->post('/lines/delete', [LineController::class, 'delete']);

        $this->get('/stops', [StopController::class, 'index']);
        $this->post('/stops/store', [StopController::class, 'store']);
        $this->post('/stops/delete', [StopController::class, 'delete']);

        $this->get('/works', [WorksController::class, 'index']);
        $this->post('/works/store', [WorksController::class, 'store']);
        $this->post('/works/update', [WorksController::class, 'updateProgress']);
        $this->post('/works/delete', [WorksController::class, 'delete']);

        $this->get('/vehicles', [VehicleController::class, 'index']);
        $this->post('/vehicles/store', [VehicleController::class, 'store']);
        $this->post('/vehicles/delete', [VehicleController::class, 'delete']);

        $this->get('/tickets', [TicketController::class, 'index']);
        $this->post('/tickets/status', [TicketController::class, 'updateStatus']);

        $this->get('/users', [UserController::class, 'index']);
        $this->post('/users/store', [UserController::class, 'store']);
        $this->post('/users/role', [UserController::class, 'updateRole']);
    }

    private function addRoute(string $method, string $pattern, array $handler): void
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized === '//') {
            $normalized = '/';
        }

        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $normalized);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);

        if ($this->basePath !== '' && str_starts_with($path, $this->basePath)) {
            $path = substr($path, strlen($this->basePath));
        }

        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        $method = strtoupper($requestMethod);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $val) {
                    if (!is_int($key)) {
                        $params[$key] = $val;
                    }
                }

                [$controllerClass, $action] = $route['handler'];
                $controller = new $controllerClass();
                $controller->$action(...array_values($params));
                return;
            }
        }

        http_response_code(404);
        echo '404 - Page introuvable';
    }
}