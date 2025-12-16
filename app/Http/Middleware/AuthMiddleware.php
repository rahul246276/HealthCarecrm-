<?php

namespace App\Http\Middleware;

use App\Core\Request;
use App\Core\Response;

class AuthMiddleware
{
    public function handle(Request $request, Response $response): void
    {
        if (!isset($_SESSION['user'])) {
            $response->redirect('/login');
        }
    }
}

