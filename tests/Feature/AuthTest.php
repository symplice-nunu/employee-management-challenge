<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_register()
    {
        $response = $this->postJson('/api/auth/register', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'employee_identifier' => 'EMP001',
            'phone_number' => '+1234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'employee' => [
                    'id',
                    'first_name',
                    'last_name',
                    'email',
                    'employee_identifier',
                    'phone_number',
                ],
                'token',
            ]);

        $this->assertDatabaseHas('employees', [
            'email' => 'john@example.com',
            'employee_identifier' => 'EMP001',
        ]);
    }

    public function test_employee_can_login()
    {
        $employee = Employee::factory()->create([
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'employee' => [
                    'id',
                    'email',
                ],
                'token',
            ]);
    }

    public function test_employee_can_logout()
    {
        $employee = Employee::factory()->create();
        $token = $employee->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/auth/logout');

        $response->assertStatus(200);
    }

    public function test_can_request_password_reset()
    {
        $employee = Employee::factory()->create();

        $response = $this->postJson('/api/auth/forgot-password', [
            'email' => $employee->email,
        ]);

        $response->assertStatus(200);
    }
}