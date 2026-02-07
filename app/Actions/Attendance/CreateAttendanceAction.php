<?php

namespace App\Actions\Attendance;

use App\DTOs\AttendanceData;
use App\Events\AttendanceRecorded;
use App\Models\Attendance;
use Carbon\Carbon;
use Spatie\QueueableAction\QueueableAction;

class CreateAttendanceAction
{
    use QueueableAction;

    public function execute(AttendanceData $data): Attendance
    {
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $data->employee_id,
                'date' => Carbon::today(),
            ],
            [
                'clock_in' => $data->clock_in ?? Carbon::now(),
                'clock_out' => $data->clock_out,
                'status' => $data->status,
                'notes' => $data->notes,
            ]
        );

        event(new AttendanceRecorded($attendance));

        return $attendance;
    }
}