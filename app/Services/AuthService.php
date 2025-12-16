<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        if (!$user) {
            return false;
        }

        if ($user->status !== 'active') {
            return false;
        }

        if (!password_verify($password, $user->password_hash)) {
            return false;
        }

        // Optionally rehash if needed
        if (password_needs_rehash($user->password_hash, PASSWORD_DEFAULT)) {
            // skipping update for brevity; add when user update method exists
        }

        $this->users->recordLogin($user->id);
        $_SESSION['user'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        return true;
    }

    public function logout(): void
    {
        // Clear all session variables
        $_SESSION = [];
        
        // Delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
    }
}

