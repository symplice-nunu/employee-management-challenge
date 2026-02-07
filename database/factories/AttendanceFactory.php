<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        $clockIn = fake()->dateTimeBetween('-1 month', 'now');
        $clockOut = (clone $clockIn)->modify('+' . fake()->numberBetween(6, 9) . ' hours');

        return [
            'employee_id' => Employee::factory(),
            'date' => $clockIn,
            'clock_in' => $clockIn,
            'clock_out' => fake()->boolean(80) ? $clockOut : null,
            'status' => fake()->randomElement(['present', 'late', 'half_day']),
            'notes' => fake()->boolean(20) ? fake()->sentence() : null,
        ];
    }
}