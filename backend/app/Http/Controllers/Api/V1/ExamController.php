<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Examination;
use App\Models\Mark;
use App\Models\Student;
use App\Services\ExamResultService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct(private readonly ExamResultService $examResultService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Examination::with('subjects.subject:id,name')->orderByDesc('start_date')->get(),
        ]);
    }

    public function enterMarks(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'examination_subject_id' => ['required', 'exists:examination_subjects,id'],
            'student_id' => ['required', 'exists:students,id'],
            'marks_obtained' => ['required', 'numeric', 'min:0'],
            'is_absent' => ['sometimes', 'boolean'],
        ]);

        $mark = Mark::updateOrCreate(
            [
                'examination_subject_id' => $validated['examination_subject_id'],
                'student_id' => $validated['student_id'],
            ],
            [
                'marks_obtained' => $validated['marks_obtained'],
                'is_absent' => $validated['is_absent'] ?? false,
                'entered_by' => $request->user()->id,
            ]
        );

        return response()->json(['data' => $mark], 201);
    }

    public function publish(Examination $examination): JsonResponse
    {
        $results = $this->examResultService->publishResults($examination);

        return response()->json([
            'message' => 'Results published successfully.',
            'count' => count($results),
        ]);
    }

    public function analytics(Student $student): JsonResponse
    {
        return response()->json([
            'data' => $this->examResultService->getStudentAnalytics($student),
        ]);
    }
}
