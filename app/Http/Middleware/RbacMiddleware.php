<?php

namespace App\Http\Middleware;

use App\Core\Request;
use App\Core\Response;

class RbacMiddleware
{
    private array $permissions;

    public function __construct()
    {
        // Default permission map placeholder; replace with DB-driven checks.
        $this->permissions = [
            'Super Admin' => ['*'],
            'Admin' => ['dashboard.view'],
            'Doctor' => ['dashboard.view'],
            'Staff' => ['dashboard.view'],
            'Patient' => ['portal.view'],
        ];
    }

    public function handle(Request $request, Response $response): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            $response->redirect('/login');
        }

        $role = $user['role'] ?? '';
        $uri = $request->uri();
        $required = $this->requiredPermission($uri);

        if ($required && !$this->hasPermission($role, $required)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    private function requiredPermission(string $uri): ?string
    {
        return match ($uri) {
            '/', '/dashboard' => 'dashboard.view',
            default => null,
        };
    }

    private function hasPermission(string $role, string $permission): bool
    {
        $grants = $this->permissions[$role] ?? [];
        return in_array('*', $grants, true) || in_array($permission, $grants, true);
    }
}

