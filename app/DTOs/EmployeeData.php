<?php

namespace App\DTOs;

use Spatie\LaravelData\Data;

class EmployeeData extends Data
{
    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $email,
        public string $employee_identifier,
        public ?string $phone_number = null,
        public ?string $password = null,
    ) {}

    public static function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:employees'],
            'employee_identifier' => ['required', 'string', 'max:50', 'unique:employees'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }
}