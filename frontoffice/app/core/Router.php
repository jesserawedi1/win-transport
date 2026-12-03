<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];
    private string $basePath = '';

    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function get(string $path, array|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, array|callable $handler): void
    {
        $normalized = $this->normalizePath($path);
        $pattern = $this->compilePattern($normalized);

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $requestUri, string $requestMethod): void
    {
        $method = strtoupper($requestMethod);
        $path = $this->extractPath($requestUri);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['pattern'], $path, $matches)) {
                $params = array_filter(
                    $matches,
                    fn($key) => !is_int($key),
                    ARRAY_FILTER_USE_KEY
                );

                $this->invokeHandler($route['handler'], $params);
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }

    private function extractPath(string $requestUri): string
    {
        $uriPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';

        if ($this->basePath !== '' && str_starts_with($uriPath, $this->basePath)) {
            $uriPath = substr($uriPath, strlen($this->basePath)) ?: '/';
        }

        return $this->normalizePath($uriPath);
    }

    private function normalizePath(string $path): string
    {
        $trimmed = trim($path, '/');

        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    private function compilePattern(string $path): string
    {
        if ($path === '/') {
            return '#^/$#';
        }

        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);

        return '#^' . $regex . '$#';
    }

    private function invokeHandler(array|callable $handler, array $params): void
    {
        if (!is_array($handler)) {
            call_user_func_array($handler, array_values($params));
            return;
        }

        if (count($handler) !== 2) {
            throw new InvalidArgumentException('Invalid route handler.');
        }

        [$controllerClass, $action] = $handler;

        if (!class_exists($controllerClass)) {
            $file = __DIR__ . '/../controllers/' . basename($controllerClass) . '.php';
            if (!file_exists($file)) {
                throw new RuntimeException("Controller file not found: {$file}");
            }
            require_once $file;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            throw new RuntimeException("Method {$action} not found in {$controllerClass}");
        }

        // Convertit chaque parametre d'URL selon le type declare par la methode
        // (int pour {id}, string pour {code}) afin de ne jamais declencher de TypeError.
        $reflection = new ReflectionMethod($controller, $action);
        $typedParams = [];
        foreach ($reflection->getParameters() as $index => $parameter) {
            $value = array_values($params)[$index] ?? null;
            $type = $parameter->getType();
            if ($value !== null && $type instanceof ReflectionNamedType && $type->getName() === 'int') {
                if (!ctype_digit((string) $value)) {
                    http_response_code(404);
                    echo '404 Not Found';
                    return;
                }
                $value = (int) $value;
            }
            $typedParams[] = $value;
        }

        $controller->{$action}(...$typedParams);
    }
}