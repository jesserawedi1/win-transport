<?php

declare(strict_types=1);

final class UserModel extends Model
{
    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getAll(): array
    {
        return $this->db->query('SELECT id, full_name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
    }

    public function create(string $fullName, string $email, string $plainPassword, string $role): int
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, email, password_hash, role)
             VALUES (:full_name, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'full_name' => $fullName,
            'email' => strtolower(trim($email)),
            'password_hash' => $hash,
            'role' => $role,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET role = :role WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'role' => $role,
        ]);
    }
}