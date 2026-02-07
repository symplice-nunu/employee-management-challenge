<?php

namespace App\DTOs;

use Carbon\Carbon;
use Spatie\LaravelData\Data;

class AttendanceData extends Data
{
    public function __construct(
        public int $employee_id,
        public ?Carbon $clock_in = null,
        public ?Carbon $clock_out = null,
        public ?string $status = 'present',
        public ?string $notes = null,
    ) {}

    public static function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'clock_in' => ['nullable', 'date'],
            'clock_out' => ['nullable', 'date', 'after:clock_in'],
            'status' => ['nullable', 'in:present,absent,late,half_day'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}