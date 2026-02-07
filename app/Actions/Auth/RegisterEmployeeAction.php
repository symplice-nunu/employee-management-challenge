<?php

namespace App\Actions\Auth;

use App\DTOs\EmployeeData;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Spatie\QueueableAction\QueueableAction;

class RegisterEmployeeAction
{
    use QueueableAction;

    public function execute(EmployeeData $data): Employee
    {
        return Employee::create([
            'first_name' => $data->first_name,
            'last_name' => $data->last_name,
            'email' => $data->email,
            'employee_identifier' => $data->employee_identifier,
            'phone_number' => $data->phone_number,
            'password' => Hash::make($data->password),
        ]);
    }
}