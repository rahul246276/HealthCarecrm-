<?php

namespace App\Repositories;

use App\Models\Patient;
use PDO;

class PatientRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function all(int $limit = 50): array
    {
        $stmt = $this->db->prepare('SELECT * FROM patients ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn ($row) => Patient::fromArray($row), $stmt->fetchAll());
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO patients (first_name, last_name, email, phone, gender, dob, notes, created_at)
             VALUES (:first_name, :last_name, :email, :phone, :gender, :dob, :notes, NOW())'
        );
        $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'gender' => $data['gender'] ?? null,
            'dob' => $data['dob'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM patients')->fetchColumn();
    }
}

