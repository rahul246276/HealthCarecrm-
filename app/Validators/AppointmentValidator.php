<?php

namespace App\Validators;

class AppointmentValidator
{
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['patient_id'])) {
            $errors[] = 'Patient is required.';
        }
        if (empty($data['scheduled_at'])) {
            $errors[] = 'Scheduled date/time is required.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}(:\d{2})?$/', $data['scheduled_at'])) {
            $errors[] = 'Use format YYYY-MM-DD HH:MM.';
        }
        if (!empty($data['status']) && !in_array($data['status'], ['Scheduled', 'Completed', 'Cancelled'], true)) {
            $errors[] = 'Status must be Scheduled, Completed, or Cancelled.';
        }

        return $errors;
    }
}

