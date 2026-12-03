<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->query(
            "SELECT * FROM users WHERE email = :email LIMIT 1",
            ['email' => strtolower(trim($email))]
        );
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function createUser(string $fullName, string $email, string $password): array
    {
        $cleanEmail = strtolower(trim($email));
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->query(
            "INSERT INTO users (full_name, email, password_hash, role) VALUES (:name, :email, :hash, 'passenger')",
            [
                'name' => trim($fullName),
                'email' => $cleanEmail,
                'hash' => $hash,
            ]
        );

        return $this->findByEmail($cleanEmail) ?? [];
    }
}