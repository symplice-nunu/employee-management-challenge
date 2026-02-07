<?php

namespace App\Listeners;

use App\Events\AttendanceRecorded;
use App\Mail\AttendanceRecordedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendAttendanceNotification implements ShouldQueue
{
    public function handle(AttendanceRecorded $event): void
    {
        Mail::to($event->attendance->employee->email)
            ->queue(new AttendanceRecordedMail($event->attendance));
    }
}