<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header-info { margin-bottom: 30px; }
        .header-info p { margin: 5px 0; }
    </style>
</head>
<body>
    <h1>Attendance Report</h1>
    
    <div class="header-info">
        <p><strong>Generated:</strong> {{ now()->format('F d, Y H:i:s') }}</p>
        @if(request('start_date') || request('end_date'))
            <p><strong>Period:</strong> 
                {{ request('start_date') ? date('M d, Y', strtotime(request('start_date'))) : 'Start' }} 
                to 
                {{ request('end_date') ? date('M d, Y', strtotime(request('end_date'))) : 'End' }}
            </p>
        @endif
        @if(request('employee_id') && isset($employee))
            <p><strong>Employee:</strong> {{ $employee->full_name }} ({{ $employee->employee_identifier }})</p>
        @endif
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Date</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->employee->employee_identifier }}</td>
                    <td>{{ $attendance->employee->full_name }}</td>
                    <td>{{ $attendance->date->format('Y-m-d') }}</td>
                    <td>{{ $attendance->clock_in?->format('H:i:s') ?? 'N/A' }}</td>
                    <td>{{ $attendance->clock_out?->format('H:i:s') ?? 'N/A' }}</td>
                    <td>{{ $attendance->duration ?? 'N/A' }}</td>
                    <td>{{ ucfirst($attendance->status) }}</td>
                    <td>{{ $attendance->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">No attendance records found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>