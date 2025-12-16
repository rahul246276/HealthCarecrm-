<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Http\Middleware\CsrfMiddleware;
use App\Repositories\AppointmentRepository;
use App\Repositories\PatientRepository;
use App\Validators\AppointmentValidator;

class AppointmentController extends Controller
{
    public function __construct(
        private AppointmentRepository $appointments,
        private PatientRepository $patients,
        private AppointmentValidator $validator = new AppointmentValidator()
    ) {
    }

    public function index(): void
    {
        try {
            $upcoming = $this->appointments->upcoming();
            $patients = $this->patients->all(200);
        } catch (\Throwable $e) {
            // If database error, use empty arrays
            $upcoming = [];
            $patients = [];
        }

        $this->view('appointments.index', [
            'appointments' => $upcoming,
            'patients' => $patients,
            'csrf' => CsrfMiddleware::token(),
        ]);
    }

    public function store(): void
    {
        $rawScheduled = trim((string) $this->request->input('scheduled_at'));
        $normalized = str_replace('T', ' ', $rawScheduled);
        $data = [
            'patient_id' => (int) $this->request->input('patient_id'),
            'scheduled_at' => $normalized,
            'doctor' => trim((string) $this->request->input('doctor')),
            'reason' => trim((string) $this->request->input('reason')),
            'status' => trim((string) $this->request->input('status')),
        ];

        $errors = $this->validator->validate($data);
        if ($errors) {
            $this->flash('danger', implode(' ', $errors));
            $this->redirect('/appointments');
        }

        $this->appointments->create($data);
        $this->flash('success', 'Appointment scheduled.');
        $this->redirect('/appointments');
    }
}

