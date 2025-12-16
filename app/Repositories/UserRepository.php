<?php

namespace App\Repositories;

use App\Models\User;
use PDO;

class UserRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ? User::fromArray($row) : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, role, password_hash, status, created_at, updated_at)
             VALUES (:name, :email, :role, :password_hash, :status, NOW(), NOW())'
        );
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password_hash' => $data['password_hash'],
            'status' => $data['status'] ?? 'active',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function recordLogin(int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login_at = NOW(), updated_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $userId]);
    }

    public function ensureDemoAdmin(): void
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS cnt FROM users');
        $count = (int) ($stmt->fetch()['cnt'] ?? 0);
        if ($count > 0) {
            return;
        }

        $this->create([
            'name' => 'Demo Admin',
            'email' => 'admin@example.com',
            'role' => 'Admin',
            'password_hash' => password_hash('password', PASSWORD_DEFAULT),
            'status' => 'active',
        ]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}

