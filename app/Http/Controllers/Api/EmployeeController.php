<?php

namespace App\Http\Controllers\Api;

use App\DTOs\EmployeeData;
use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Knuckles\Scribe\Attributes\Authenticated;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\ResponseFromApiResource;

#[Group('Employees', 'Employee management endpoints')]
#[Authenticated]
class EmployeeController extends Controller
{
    #[Endpoint('List all employees')]
    #[ResponseFromApiResource(EmployeeResource::class, Employee::class, collection: true)]
    public function index(): JsonResponse
    {
        $employees = Employee::paginate(20);

        return EmployeeResource::collection($employees)->response();
    }

    #[Endpoint('Create a new employee')]
    #[BodyParam('first_name', 'string', 'Employee first name')]
    #[BodyParam('last_name', 'string', 'Employee last name')]
    #[BodyParam('email', 'string', 'Employee email address')]
    #[BodyParam('employee_identifier', 'string', 'Employee unique identifier')]
    #[BodyParam('phone_number', 'string', 'Employee phone number', required: false)]
    #[BodyParam('password', 'string', 'Password')]
    #[BodyParam('password_confirmation', 'string', 'Password confirmation')]
    #[ResponseFromApiResource(EmployeeResource::class, Employee::class)]
    public function store(Request $request): JsonResponse
    {
        $data = EmployeeData::validate($request->all());

        $employee = Employee::create([
            ...$data->toArray(),
            'password' => Hash::make($data->password),
        ]);

        return EmployeeResource::make($employee)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[Endpoint('Show employee details')]
    #[ResponseFromApiResource(EmployeeResource::class, Employee::class)]
    public function show(Employee $employee): JsonResponse
    {
        return EmployeeResource::make($employee)->response();
    }

    #[Endpoint('Update employee')]
    #[BodyParam('first_name', 'string', 'Employee first name', required: false)]
    #[BodyParam('last_name', 'string', 'Employee last name', required: false)]
    #[BodyParam('email', 'string', 'Employee email address', required: false)]
    #[BodyParam('phone_number', 'string', 'Employee phone number', required: false)]
    #[ResponseFromApiResource(EmployeeResource::class, Employee::class)]
    public function update(Request $request, Employee $employee): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:employees,email,' . $employee->id],
            'phone_number' => ['nullable', 'string', 'max:20'],
        ]);

        $employee->update($validated);

        return EmployeeResource::make($employee)->response();
    }

    #[Endpoint('Delete employee')]
    public function destroy(Employee $employee): JsonResponse
    {
        $employee->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}