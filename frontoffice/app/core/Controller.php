<?php

declare(strict_types=1);

class Controller
{
    protected function model(string $model): object
    {
        $modelClass = basename($model);
        $filePath = __DIR__ . '/../models/' . $modelClass . '.php';

        if (!file_exists($filePath)) {
            throw new RuntimeException("Model file not found: {$filePath}");
        }

        require_once $filePath;

        return new $modelClass();
    }

    protected function render(string $view, array $data = []): void
    {
        $cleanView = ltrim($view, '/');
        $filePath = __DIR__ . '/../views/' . $cleanView . '.php';

        if (!file_exists($filePath)) {
            throw new RuntimeException("View file not found: {$filePath}");
        }

        extract($data, EXTR_SKIP);

        require $filePath;
    }

    protected function json(mixed $payload, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): never
    {
        $clean = ltrim($path, '/');
        $target = BASE_URL . ($clean === '' ? '/' : '/' . $clean);
        header("Location: {$target}");
        exit;
    }
}