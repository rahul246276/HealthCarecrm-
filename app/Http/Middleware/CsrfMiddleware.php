<?php

namespace App\Http\Middleware;

use App\Core\Request;
use App\Core\Response;

class CsrfMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if ($request->method() === 'POST') {
            $token = $request->input('_token');
            if (!$token || !hash_equals($_SESSION['_token'] ?? '', $token)) {
                http_response_code(419);
                echo 'CSRF token mismatch';
                exit;
            }
        }
    }

    public static function token(): string
    {
        if (!isset($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_token'];
    }
}

