<?php

namespace App\Models;

class Patient
{
    public int $id;
    public string $first_name;
    public string $last_name;
    public ?string $email = null;
    public ?string $phone = null;
    public ?string $gender = null;
    public ?string $dob = null;
    public ?string $notes = null;
    public ?string $created_at = null;

    public function fullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public static function fromArray(array $row): self
    {
        $p = new self();
        $p->id = (int) $row['id'];
        $p->first_name = $row['first_name'];
        $p->last_name = $row['last_name'];
        $p->email = $row['email'] ?? null;
        $p->phone = $row['phone'] ?? null;
        $p->gender = $row['gender'] ?? null;
        $p->dob = $row['dob'] ?? null;
        $p->notes = $row['notes'] ?? null;
        $p->created_at = $row['created_at'] ?? null;
        return $p;
    }
}

