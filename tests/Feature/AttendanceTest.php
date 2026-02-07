<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_clock_in()
    {
        $employee = Employee::factory()->create();
        $token = $employee->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/attendances/clock', [
            'employee_id' => $employee->id,
            'clock_in' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'employee_id',
                    'clock_in',
                    'is_clocked_in',
                ],
            ])
            ->assertJsonPath('data.is_clocked_in', true);
    }

    public function test_can_clock_out()
    {
        $employee = Employee::factory()->create();
        $token = $employee->createToken('test-token')->plainTextToken;

        // First clock in
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/attendances/clock', [
            'employee_id' => $employee->id,
            'clock_in' => now()->subHours(8)->format('Y-m-d H:i:s'),
        ]);

        // Then clock out
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/attendances/clock', [
            'employee_id' => $employee->id,
            'clock_out' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.is_clocked_in', false);
    }

    public function test_can_get_attendance_status()
    {
        $employee = Employee::factory()->create();
        $token = $employee->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/attendances/' . $employee->id . '/status');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'is_clocked_in',
                'today_attendance',
            ]);
    }

    public function test_can_generate_pdf_report()
    {
        $employee = Employee::factory()->create();
        Attendance::factory()->count(5)->create(['employee_id' => $employee->id]);
        
        $token = $employee->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/attendances/report/pdf?start_date=' . now()->subDays(7)->format('Y-m-d'));

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/pdf');
    }
}