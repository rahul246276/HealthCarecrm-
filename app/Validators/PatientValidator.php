<?php

namespace App\Validators;

class PatientValidator
{
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['first_name'])) {
            $errors[] = 'First name is required.';
        }
        if (empty($data['last_name'])) {
            $errors[] = 'Last name is required.';
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email must be valid.';
        }
        if (!empty($data['dob']) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['dob'])) {
            $errors[] = 'Date of birth must be YYYY-MM-DD.';
        }

        return $errors;
    }
}

