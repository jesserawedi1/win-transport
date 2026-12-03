<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';

class AuthController extends Controller
{
    public function login(): void
    {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $userModel = $this->model('User');
        $user = $userModel->findByEmail($email);

        if ($user !== null && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
        }

        $this->redirect('/lines');
    }

    public function register(): void
    {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($fullName !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
            $userModel = $this->model('User');
            if ($userModel->findByEmail($email) === null) {
                $user = $userModel->createUser($fullName, $email, $password);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'];
            }
        }

        $this->redirect('/lines');
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role']);
        $this->redirect('/lines');
    }
}