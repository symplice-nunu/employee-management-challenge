<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\RegisterEmployeeAction;
use App\DTOs\EmployeeData;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\ResponseFromApiResource;

#[Group('Authentication', 'Authentication endpoints')]
class AuthController extends Controller
{
    public function __construct(
        private readonly RegisterEmployeeAction $registerEmployee
    ) {}

    #[Endpoint('Register a new employee')]
    #[BodyParam('first_name', 'string', 'Employee first name')]
    #[BodyParam('last_name', 'string', 'Employee last name')]
    #[BodyParam('email', 'string', 'Employee email address')]
    #[BodyParam('employee_identifier', 'string', 'Employee unique identifier')]
    #[BodyParam('phone_number', 'string', 'Employee phone number', required: false)]
    #[BodyParam('password', 'string', 'Password')]
    #[BodyParam('password_confirmation', 'string', 'Password confirmation')]
    #[ResponseFromApiResource(\App\Http\Resources\EmployeeResource::class, Employee::class)]
    public function register(Request $request): JsonResponse
    {
        $data = EmployeeData::validate($request->all());
        
        $employee = $this->registerEmployee->execute($data);

        $token = $employee->createToken('auth_token')->plainTextToken;

        return response()->json([
            'employee' => $employee,
            'token' => $token,
        ], Response::HTTP_CREATED);
    }

    #[Endpoint('Login employee')]
    #[BodyParam('email', 'string', 'Employee email')]
    #[BodyParam('password', 'string', 'Employee password')]
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $employee = Employee::where('email', $request->email)->firstOrFail();
        $token = $employee->createToken('auth_token')->plainTextToken;

        return response()->json([
            'employee' => $employee,
            'token' => $token,
        ]);
    }

    #[Endpoint('Logout employee')]
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out']);
    }

    #[Endpoint('Request password reset')]
    #[BodyParam('email', 'string', 'Employee email address')]
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return response()->json([
            'message' => __($status)
        ], $status === Password::RESET_LINK_SENT 
            ? Response::HTTP_OK 
            : Response::HTTP_BAD_REQUEST
        );
    }

    #[Endpoint('Reset password')]
    #[BodyParam('token', 'string', 'Password reset token')]
    #[BodyParam('email', 'string', 'Employee email address')]
    #[BodyParam('password', 'string', 'New password')]
    #[BodyParam('password_confirmation', 'string', 'Password confirmation')]
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (Employee $employee, string $password) {
                $employee->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $employee->save();

                event(new PasswordReset($employee));
            }
        );

        return response()->json([
            'message' => __($status)
        ], $status === Password::PASSWORD_RESET
            ? Response::HTTP_OK
            : Response::HTTP_BAD_REQUEST
        );
    }
}