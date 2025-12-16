<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Repositories\AppointmentRepository;
use App\Repositories\PatientRepository;
use App\Repositories\UserRepository;

class DashboardController extends Controller
{
    public function __construct(
        private PatientRepository $patients,
        private AppointmentRepository $appointments,
        private UserRepository $users
    ) {
    }

    public function index(): void
    {
        $user = $_SESSION['user'] ?? null;
        $stats = [
            'patients' => $this->safe(() => $this->patients->count()),
            'appointments_today' => $this->safe(() => $this->appointments->countToday()),
            'users' => $this->safe(() => $this->users->countAll()),
        ];
        $upcoming = $this->safe(fn () => $this->appointments->upcoming(5), []);

        $this->view('dashboard.index', [
            'user' => $user,
            'stats' => $stats,
            'upcoming' => $upcoming,
        ]);
    }

    private function safe(callable $fn, $default = 0)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

