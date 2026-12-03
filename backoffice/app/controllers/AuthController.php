<?php

declare(strict_types=1);

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['bo_user'])) {
            $this->redirect('/dashboard');
        }
        $this->render('auth/login');
    }

    public function login(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/login');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Veuillez saisir votre email et votre mot de passe.');
            $this->redirect('/login');
        }

        $user = (new UserModel())->findByEmail($email);
        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $this->setFlash('error', 'Identifiants incorrects.');
            $this->redirect('/login');
        }

        $role = (string) ($user['role'] ?? 'passenger');
        if (!in_array($role, ['admin', 'agent'], true)) {
            $this->setFlash('error', 'Ce compte ne dispose pas des droits d’accès au backoffice.');
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['bo_user'] = [
            'id' => (int) $user['id'],
            'full_name' => (string) $user['full_name'],
            'email' => (string) $user['email'],
            'role' => $role,
        ];

        $this->setFlash('success', 'Connexion réussie.');
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/dashboard');
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        session_name(SESSION_NAME);
        session_start();
        $this->setFlash('success', 'Vous avez été déconnecté.');
        $this->redirect('/login');
    }
}