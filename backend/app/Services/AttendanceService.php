<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    public function markStudentAttendance(
        School $school,
        int $academicYearId,
        Student $student,
        string $date,
        string $status,
        ?string $arrivalTime = null,
        ?int $markedBy = null,
        ?string $remarks = null,
    ): StudentAttendance {
        $isLate = $status === 'late';

        if ($arrivalTime && in_array($status, ['present', 'late'], true)) {
            $cutoff = Carbon::parse($date . ' ' . $school->opening_time)
                ->addMinutes((int) $school->late_grace_minutes);
            $arrival = Carbon::parse($date . ' ' . $arrivalTime);
            if ($arrival->greaterThan($cutoff)) {
                $isLate = true;
                $status = 'late';
            }
        }

        $record = StudentAttendance::updateOrCreate(
            [
                'school_id' => $school->id,
                'student_id' => $student->id,
                'date' => $date,
            ],
            [
                'academic_year_id' => $academicYearId,
                'standard_id' => $student->standard_id,
                'division_id' => $student->division_id,
                'status' => $status,
                'arrival_time' => $arrivalTime,
                'is_late' => $isLate,
                'marked_by' => $markedBy,
                'remarks' => $remarks,
            ]
        );

        if (in_array($status, ['absent', 'late'], true)) {
            $this->notifyParents($student, $status, $date);
        }

        return $record;
    }

    public function getStudentSummary(int $studentId, ?int $academicYearId = null): array
    {
        $query = StudentAttendance::where('student_id', $studentId)
            ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId));

        $total = (clone $query)->count();
        $present = (clone $query)->whereIn('status', ['present', 'late'])->count();
        $absent = (clone $query)->where('status', 'absent')->count();
        $late = (clone $query)->where('is_late', true)->count();

        return [
            'total_days' => $total,
            'present_days' => $present,
            'absent_days' => $absent,
            'late_days' => $late,
            'percentage' => $total > 0 ? round(($present / $total) * 100, 2) : 0.0,
        ];
    }

    public function importCsvRows(School $school, int $academicYearId, array $rows, int $markedBy): array
    {
        $imported = 0;
        $errors = [];

        DB::transaction(function () use ($school, $academicYearId, $rows, $markedBy, &$imported, &$errors) {
            foreach ($rows as $index => $row) {
                $admissionNo = trim((string) ($row['admission_number'] ?? ''));
                $date = trim((string) ($row['date'] ?? ''));
                $status = strtolower(trim((string) ($row['status'] ?? 'present')));

                $student = Student::where('school_id', $school->id)
                    ->where('admission_number', $admissionNo)
                    ->first();

                if (! $student || ! $date) {
                    $errors[] = ['row' => $index + 1, 'message' => "Invalid admission_number ({$admissionNo}) or date"];
                    continue;
                }

                $this->markStudentAttendance(
                    $school,
                    $academicYearId,
                    $student,
                    $date,
                    in_array($status, ['present', 'absent', 'late', 'half_day', 'on_leave'], true) ? $status : 'present',
                    $row['arrival_time'] ?? null,
                    $markedBy,
                    $row['remarks'] ?? null,
                );
                $imported++;
            }
        });

        return [
            'total_rows' => count($rows),
            'imported_rows' => $imported,
            'failed_rows' => count($errors),
            'errors' => $errors,
        ];
    }

    private function notifyParents(Student $student, string $status, string $date): void
    {
        $student->loadMissing('parents.user');
        $label = $status === 'late' ? 'arrived late' : 'was marked absent';

        foreach ($student->parents as $parent) {
            if ($parent->user) {
                $this->notificationService->send(
                    $parent->user,
                    'Attendance Alert',
                    "{$student->full_name} {$label} on {$date}.",
                    ['student_id' => $student->id, 'date' => $date, 'status' => $status],
                    $student->school_id
                );
            }
        }
    }
}
