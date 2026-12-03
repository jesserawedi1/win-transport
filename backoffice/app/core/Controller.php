<?php

declare(strict_types=1);

abstract class Controller
{
    protected function render(string $viewPath, array $data = []): void
    {
        $data['csrfToken'] = $this->getCsrfToken();
        $data['flash'] = $this->consumeFlash();
        $data['currentUser'] = $_SESSION['bo_user'] ?? null;
        $data['activePath'] = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        extract($data, EXTR_SKIP);

        $fullPath = __DIR__ . '/../views/' . ltrim($viewPath, '/') . '.php';
        if (!is_file($fullPath)) {
            http_response_code(500);
            echo 'Vue introuvable : ' . htmlspecialchars($viewPath, ENT_QUOTES, 'UTF-8');
            exit;
        }

        require $fullPath;
    }

    protected function redirect(string $path): void
    {
        $base = defined('BASE_URL') ? rtrim((string) BASE_URL, '/') : '';
        $target = preg_match('#^https?://#i', $path) === 1 ? $path : ($base . '/' . ltrim($path, '/'));
        header('Location: ' . $target);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['bo_flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    protected function consumeFlash(): ?array
    {
        if (!isset($_SESSION['bo_flash']) || !is_array($_SESSION['bo_flash'])) {
            return null;
        }
        $flash = $_SESSION['bo_flash'];
        unset($_SESSION['bo_flash']);
        return $flash;
    }

    protected function getCsrfToken(): string
    {
        if (empty($_SESSION['bo_csrf']) || !is_string($_SESSION['bo_csrf'])) {
            $_SESSION['bo_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['bo_csrf'];
    }

    protected function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['bo_csrf'] ?? '';
        return is_string($token) && is_string($sessionToken) && $token !== '' && hash_equals($sessionToken, $token);
    }

    protected function requireAuth(?array $allowedRoles = null): void
    {
        $user = $_SESSION['bo_user'] ?? null;
        if (!is_array($user) || empty($user['id'])) {
            $this->setFlash('error', 'Veuillez vous connecter pour accéder au backoffice.');
            $this->redirect('/login');
        }

        if ($allowedRoles !== null) {
            $role = (string) ($user['role'] ?? '');
            if (!in_array($role, $allowedRoles, true)) {
                // Pas de http_response_code(403) ici : un code 4xx avec un en-tete
                // Location n'est pas suivi par le navigateur (page blanche).
                $this->setFlash('error', 'Accès refusé pour votre rôle.');
                $this->redirect('/dashboard');
            }
        }
    }
}