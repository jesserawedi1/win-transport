<?php

declare(strict_types=1);

final class UserController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin']);
        $this->render('users/index', [
            'users' => (new UserModel())->getAll(),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/users');
        }

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $role = (string) ($_POST['role'] ?? 'agent');

        if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $this->setFlash('error', 'Données utilisateur invalides (mot de passe de 6 caractères minimum).');
            $this->redirect('/users');
        }

        if (!in_array($role, ['passenger', 'agent', 'admin'], true)) {
            $role = 'passenger';
        }

        $userModel = new UserModel();
        if ($userModel->findByEmail($email) !== null) {
            $this->setFlash('error', 'Cet email est déjà utilisé.');
            $this->redirect('/users');
        }

        try {
            $userModel->create($fullName, $email, $password, $role);
            $this->setFlash('success', 'Compte créé avec succès.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Cet email est déjà utilisé.');
        }
        $this->redirect('/users');
    }

    public function updateRole(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/users');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $role = (string) ($_POST['role'] ?? 'passenger');

        if ($id <= 0 || !in_array($role, ['passenger', 'agent', 'admin'], true)) {
            $this->setFlash('error', 'Rôle ou utilisateur invalide.');
            $this->redirect('/users');
        }

        $currentId = (int) ($_SESSION['bo_user']['id'] ?? 0);
        if ($id === $currentId && $role !== 'admin') {
            $this->setFlash('error', 'Vous ne pouvez pas retirer votre propre rôle administrateur.');
            $this->redirect('/users');
        }

        (new UserModel())->updateRole($id, $role);
        $this->setFlash('success', 'Rôle mis à jour.');
        $this->redirect('/users');
    }
}