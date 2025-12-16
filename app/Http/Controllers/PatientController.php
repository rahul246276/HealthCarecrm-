<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Http\Middleware\CsrfMiddleware;
use App\Repositories\PatientRepository;
use App\Validators\PatientValidator;

class PatientController extends Controller
{
    public function __construct(
        private PatientRepository $patients,
        private PatientValidator $validator = new PatientValidator()
    ) {
    }

    public function index(): void
    {
        try {
            $list = $this->patients->all();
        } catch (\Throwable $e) {
            // If database error, use empty array
            $list = [];
        }
        $this->view('patients.index', ['patients' => $list, 'csrf' => CsrfMiddleware::token()]);
    }

    public function store(): void
    {
        $data = [
            'first_name' => trim((string) $this->request->input('first_name')),
            'last_name' => trim((string) $this->request->input('last_name')),
            'email' => trim((string) $this->request->input('email')),
            'phone' => trim((string) $this->request->input('phone')),
            'gender' => trim((string) $this->request->input('gender')),
            'dob' => trim((string) $this->request->input('dob')),
            'notes' => trim((string) $this->request->input('notes')),
        ];

        $errors = $this->validator->validate($data);
        if ($errors) {
            $this->flash('danger', implode(' ', $errors));
            $this->redirect('/patients');
        }

        $this->patients->create($data);
        $this->flash('success', 'Patient added.');
        $this->redirect('/patients');
    }
}

