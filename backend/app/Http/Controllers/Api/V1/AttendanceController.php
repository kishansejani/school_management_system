<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\AttendanceService;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $records = StudentAttendance::with(['student:id,first_name,last_name,admission_number,roll_number'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('date', $request->string('date')))
            ->when($request->filled('division_id'), fn ($q) => $q->where('division_id', $request->integer('division_id')))
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->integer('student_id')))
            ->orderByDesc('date')
            ->paginate($request->integer('per_page', 30));

        return response()->json($records);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'in:present,absent,late,half_day,on_leave'],
            'arrival_time' => ['nullable', 'date_format:H:i:s'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $student = Student::findOrFail($validated['student_id']);
        $academicYearId = app(TenantContext::class)->getAcademicYearId() ?? $student->academic_year_id;

        $record = $this->attendanceService->markStudentAttendance(
            $user->school,
            $academicYearId,
            $student,
            $validated['date'],
            $validated['status'],
            $validated['arrival_time'] ?? null,
            $user->id,
            $validated['remarks'] ?? null,
        );

        return response()->json(['data' => $record], 201);
    }

    public function summary(Student $student): JsonResponse
    {
        return response()->json([
            'data' => $this->attendanceService->getStudentSummary($student->id),
        ]);
    }

    public function import(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.admission_number' => ['required', 'string'],
            'rows.*.date' => ['required', 'date'],
            'rows.*.status' => ['required', 'string'],
            'rows.*.arrival_time' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $academicYearId = app(TenantContext::class)->getAcademicYearId()
            ?? $user->school->currentAcademicYear()?->id;

        $report = $this->attendanceService->importCsvRows(
            $user->school,
            (int) $academicYearId,
            $validated['rows'],
            $user->id
        );

        return response()->json(['report' => $report]);
    }
}
