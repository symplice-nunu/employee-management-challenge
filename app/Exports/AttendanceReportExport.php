<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceReportExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        private $attendances
    ) {}

    public function collection()
    {
        return $this->attendances;
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Employee Name',
            'Date',
            'Clock In',
            'Clock Out',
            'Duration',
            'Status',
            'Notes',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->employee->employee_identifier,
            $attendance->employee->full_name,
            $attendance->date->format('Y-m-d'),
            $attendance->clock_in?->format('H:i:s'),
            $attendance->clock_out?->format('H:i:s'),
            $attendance->duration ?? 'N/A',
            ucfirst($attendance->status),
            $attendance->notes,
        ];
    }
}