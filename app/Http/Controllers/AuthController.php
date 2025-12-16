<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Http\Middleware\CsrfMiddleware;
use App\Services\AuthService;
use App\Validators\LoginValidator;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private LoginValidator $validator = new LoginValidator()
    ) {
    }

    public function showLogin(): void
    {
        // If user is already logged in, redirect to dashboard
        if (isset($_SESSION['user'])) {
            $this->redirect('/dashboard');
            return;
        }
        $this->view('auth.login', ['csrf' => CsrfMiddleware::token()]);
    }

    public function login(): void
    {
        $data = [
            'email' => $this->request->input('email'),
            'password' => $this->request->input('password'),
        ];

        $errors = $this->validator->validate($data);
        if ($errors) {
            $this->view('auth.login', [
                'error' => implode(' ', $errors),
                'csrf' => CsrfMiddleware::token(),
            ]);
            return;
        }

        if ($this->auth->attempt($data['email'], $data['password'])) {
            $this->redirect('/dashboard');
            return;
        }

        $this->view('auth.login', [
            'error' => 'Invalid credentials or inactive account.',
            'csrf' => CsrfMiddleware::token(),
        ]);
    }

    public function logout(): void
    {
        $this->auth->logout();
        $this->redirect('/login');
    }
}

