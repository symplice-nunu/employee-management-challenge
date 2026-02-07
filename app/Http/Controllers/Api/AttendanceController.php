<?php

namespace App\Http\Controllers\Api;

use App\Actions\Attendance\CreateAttendanceAction;
use App\DTOs\AttendanceData;
use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Employee;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\Authenticated;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\ResponseFromApiResource;
use Maatwebsite\Excel\Facades\Excel;

#[Group('Attendance', 'Attendance management endpoints')]
#[Authenticated]
class AttendanceController extends Controller
{
    public function __construct(
        private readonly CreateAttendanceAction $createAttendance
    ) {}

    #[Endpoint('List attendance records')]
    #[BodyParam('employee_id', 'integer', 'Filter by employee ID', required: false)]
    #[BodyParam('date', 'string', 'Filter by date (YYYY-MM-DD)', required: false)]
    #[BodyParam('start_date', 'string', 'Start date for range filter', required: false)]
    #[BodyParam('end_date', 'string', 'End date for range filter', required: false)]
    #[ResponseFromApiResource(AttendanceResource::class, Attendance::class, collection: true)]
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::with('employee');

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('date')) {
            $query->whereDate('date', Carbon::parse($request->date));
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [
                Carbon::parse($request->start_date),
                Carbon::parse($request->end_date)
            ]);
        }

        $attendances = $query->latest()->paginate(50);

        return AttendanceResource::collection($attendances)->response();
    }

    #[Endpoint('Clock in/out for attendance')]
    #[BodyParam('employee_id', 'integer', 'Employee ID')]
    #[BodyParam('clock_in', 'string', 'Clock in time', required: false)]
    #[BodyParam('clock_out', 'string', 'Clock out time', required: false)]
    #[BodyParam('status', 'string', 'Attendance status', required: false)]
    #[BodyParam('notes', 'string', 'Attendance notes', required: false)]
    #[ResponseFromApiResource(AttendanceResource::class, Attendance::class)]
    public function store(Request $request): JsonResponse
    {
        $data = AttendanceData::validate($request->all());
        
        $attendance = $this->createAttendance->execute($data);

        return AttendanceResource::make($attendance)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[Endpoint('Show attendance details')]
    #[ResponseFromApiResource(AttendanceResource::class, Attendance::class)]
    public function show(Attendance $attendance): JsonResponse
    {
        return AttendanceResource::make($attendance)->response();
    }

    #[Endpoint('Update attendance record')]
    #[BodyParam('clock_in', 'string', 'Clock in time', required: false)]
    #[BodyParam('clock_out', 'string', 'Clock out time', required: false)]
    #[BodyParam('status', 'string', 'Attendance status', required: false)]
    #[BodyParam('notes', 'string', 'Attendance notes', required: false)]
    #[ResponseFromApiResource(AttendanceResource::class, Attendance::class)]
    public function update(Request $request, Attendance $attendance): JsonResponse
    {
        $validated = $request->validate([
            'clock_in' => ['nullable', 'date'],
            'clock_out' => ['nullable', 'date', 'after:clock_in'],
            'status' => ['nullable', 'in:present,absent,late,half_day'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $attendance->update($validated);

        return AttendanceResource::make($attendance)->response();
    }

    #[Endpoint('Delete attendance record')]
    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    #[Endpoint('Get current attendance status for employee')]
    public function currentStatus(Employee $employee): JsonResponse
    {
        $todayAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->first();

        return response()->json([
            'is_clocked_in' => $todayAttendance?->is_clocked_in ?? false,
            'today_attendance' => $todayAttendance ? AttendanceResource::make($todayAttendance) : null,
        ]);
    }

    #[Endpoint('Generate attendance report PDF')]
    #[BodyParam('start_date', 'string', 'Start date (YYYY-MM-DD)', required: false)]
    #[BodyParam('end_date', 'string', 'End date (YYYY-MM-DD)', required: false)]
    #[BodyParam('employee_id', 'integer', 'Employee ID', required: false)]
    public function generatePdfReport(Request $request)
    {
        $attendances = $this->getReportData($request);

        $pdf = SnappyPdf::loadView('reports.attendance', [
            'attendances' => $attendances,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'employee' => $request->has('employee_id') 
                ? Employee::find($request->employee_id)
                : null,
        ]);

        return $pdf->download('attendance-report-' . now()->format('Y-m-d') . '.pdf');
    }

    #[Endpoint('Generate attendance report Excel')]
    #[BodyParam('start_date', 'string', 'Start date (YYYY-MM-DD)', required: false)]
    #[BodyParam('end_date', 'string', 'End date (YYYY-MM-DD)', required: false)]
    #[BodyParam('employee_id', 'integer', 'Employee ID', required: false)]
    public function generateExcelReport(Request $request)
    {
        return Excel::download(
            new AttendanceReportExport($this->getReportData($request)),
            'attendance-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    private function getReportData(Request $request)
    {
        $query = Attendance::with('employee');

        if ($request->has('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [
                Carbon::parse($request->start_date),
                Carbon::parse($request->end_date)
            ]);
        } elseif ($request->has('start_date')) {
            $query->where('date', '>=', Carbon::parse($request->start_date));
        } elseif ($request->has('end_date')) {
            $query->where('date', '<=', Carbon::parse($request->end_date));
        } else {
            $query->whereMonth('date', Carbon::now()->month);
        }

        return $query->orderBy('date', 'desc')->get();
    }
}