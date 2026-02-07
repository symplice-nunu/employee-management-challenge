<!DOCTYPE html>
<html>
<head>
    <title>Attendance Recorded</title>
</head>
<body>
    <h1>Attendance {{ $attendance->clock_out ? 'Clock-Out' : 'Clock-In' }} Recorded</h1>
    
    <p>Hello {{ $attendance->employee->full_name }},</p>
    
    <p>Your attendance has been recorded:</p>
    
    <ul>
        <li><strong>Date:</strong> {{ $attendance->date->format('F d, Y') }}</li>
        <li><strong>Clock In:</strong> {{ $attendance->clock_in?->format('h:i A') ?? 'N/A' }}</li>
        <li><strong>Clock Out:</strong> {{ $attendance->clock_out?->format('h:i A') ?? 'N/A' }}</li>
        <li><strong>Status:</strong> {{ ucfirst($attendance->status) }}</li>
        @if($attendance->notes)
            <li><strong>Notes:</strong> {{ $attendance->notes }}</li>
        @endif
    </ul>
    
    <p>Thank you,<br>{{ config('app.name') }}</p>
</body>
</html>