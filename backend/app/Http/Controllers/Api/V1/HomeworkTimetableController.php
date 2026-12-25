<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeworkTimetableController extends Controller
{
    public function homeworkIndex(Request $request): JsonResponse
    {
        $homework = Homework::with(['standard:id,name', 'division:id,name', 'subject:id,name'])
            ->when($request->filled('division_id'), fn ($q) => $q->where('division_id', $request->integer('division_id')))
            ->orderByDesc('due_date')
            ->paginate(15);

        return response()->json($homework);
    }

    public function homeworkStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['required', 'exists:standards,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['required', 'date'],
        ]);

        $user = $request->user();
        $teacherId = Teacher::where('user_id', $user->id)->value('id') ?? Teacher::first()?->id;

        $hw = Homework::create([
            'academic_year_id' => app(TenantContext::class)->getAcademicYearId() ?? $user->school->currentAcademicYear()->id,
            'standard_id' => $validated['standard_id'],
            'division_id' => $validated['division_id'],
            'subject_id' => $validated['subject_id'],
            'teacher_id' => $teacherId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
        ]);

        return response()->json(['data' => $hw], 201);
    }

    public function submitHomework(Request $request, Homework $homework): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'submission_text' => ['required', 'string'],
        ]);

        $sub = HomeworkSubmission::updateOrCreate(
            ['homework_id' => $homework->id, 'student_id' => $validated['student_id']],
            ['submission_text' => $validated['submission_text'], 'submitted_at' => now()]
        );

        return response()->json(['data' => $sub], 201);
    }

    public function timetableIndex(Request $request): JsonResponse
    {
        $slots = Timetable::with(['division.standard', 'subject:id,name', 'teacher.user:id,name'])
            ->when($request->filled('division_id'), fn ($q) => $q->where('division_id', $request->integer('division_id')))
            ->orderBy('day_of_week')
            ->orderBy('period_number')
            ->get();

        return response()->json(['data' => $slots]);
    }
}
