<?php

namespace App\Models;

class Appointment
{
    public int $id;
    public int $patient_id;
    public string $scheduled_at;
    public ?string $doctor = null;
    public ?string $reason = null;
    public ?string $status = null;
    public ?string $created_at = null;
    public ?string $patient_name = null;

    public static function fromArray(array $row): self
    {
        $a = new self();
        $a->id = (int) $row['id'];
        $a->patient_id = (int) $row['patient_id'];
        $a->scheduled_at = $row['scheduled_at'];
        $a->doctor = $row['doctor'] ?? null;
        $a->reason = $row['reason'] ?? null;
        $a->status = $row['status'] ?? null;
        $a->created_at = $row['created_at'] ?? null;
        $a->patient_name = $row['patient_name'] ?? null;
        return $a;
    }
}

