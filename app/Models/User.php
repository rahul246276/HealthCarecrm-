<?php

namespace App\Models;

class User
{
    public int $id;
    public string $name;
    public string $email;
    public string $role;
    public string $password_hash;
    public string $status;
    public ?string $last_login_at;

    public static function fromArray(array $row): self
    {
        $user = new self();
        $user->id = (int) $row['id'];
        $user->name = $row['name'];
        $user->email = $row['email'];
        $user->role = $row['role'];
        $user->password_hash = $row['password_hash'];
        $user->status = $row['status'];
        $user->last_login_at = $row['last_login_at'] ?? null;
        return $user;
    }
}

