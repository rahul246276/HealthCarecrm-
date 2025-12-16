<?php

namespace App\Repositories;

use App\Models\Appointment;
use PDO;

class AppointmentRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function upcoming(int $limit = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(p.first_name, " ", p.last_name) AS patient_name
             FROM appointments a
             JOIN patients p ON p.id = a.patient_id
             WHERE a.scheduled_at >= NOW()
             ORDER BY a.scheduled_at ASC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn ($row) => Appointment::fromArray($row), $stmt->fetchAll());
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO appointments (patient_id, scheduled_at, doctor, reason, status, created_at)
             VALUES (:patient_id, :scheduled_at, :doctor, :reason, :status, NOW())'
        );
        $stmt->execute([
            'patient_id' => $data['patient_id'],
            'scheduled_at' => $data['scheduled_at'],
            'doctor' => $data['doctor'] ?? null,
            'reason' => $data['reason'] ?? null,
            'status' => $data['status'] ?? 'Scheduled',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function countToday(): int
    {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM appointments WHERE DATE(scheduled_at) = CURDATE()"
        );
        return (int) $stmt->fetchColumn();
    }
}

