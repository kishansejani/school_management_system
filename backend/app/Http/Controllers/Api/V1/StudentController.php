<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Student::with(['standard', 'division', 'academicYear']);

        if ($user->hasRole(UserRole::Parent)) {
            $parentId = ParentProfile::where('user_id', $user->id)->value('id');
            $query->whereHas('parents', fn ($q) => $q->where('parents.id', $parentId));
        } elseif ($user->hasRole(UserRole::Student)) {
            $query->where('user_id', $user->id);
        }

        $students = $query
            ->when($request->filled('standard_id'), fn ($q) => $q->where('standard_id', $request->integer('standard_id')))
            ->when($request->filled('division_id'), fn ($q) => $q->where('division_id', $request->integer('division_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->string('search');
                $q->where(fn ($sub) => $sub->where('first_name', 'like', "%{$s}%")
                    ->orWhere('last_name', 'like', "%{$s}%")
                    ->orWhere('admission_number', 'like', "%{$s}%"));
            })
            ->orderBy('first_name')
            ->paginate($request->integer('per_page', 15));

        return response()->json($students);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'standard_id' => ['required', 'exists:standards,id'],
            'division_id' => ['required', 'exists:divisions,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'dob' => ['nullable', 'date'],
            'gender' => ['sometimes', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'emergency_contact' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string'],
        ]);

        $context = app(TenantContext::class);
        $validated['academic_year_id'] = $validated['academic_year_id'] ?? $context->getAcademicYearId();
        $validated['admission_number'] = 'ADM-' . date('Y') . '-' . strtoupper(Str::random(5));
        $validated['roll_number'] = (string) (Student::where('division_id', $validated['division_id'])->count() + 1);
        $validated['admission_date'] = now()->toDateString();

        $student = Student::create($validated);

        return response()->json(['data' => $student->load(['standard', 'division'])], 201);
    }

    public function show(Student $student): JsonResponse
    {
        return response()->json(['data' => $student->load(['standard', 'division', 'academicYear', 'parents.user'])]);
    }

    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $request->validate([
            'standard_id' => ['sometimes', 'exists:standards,id'],
            'division_id' => ['sometimes', 'exists:divisions,id'],
            'first_name' => ['sometimes', 'string', 'max:100'],
            'last_name' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', 'in:active,inactive,transferred,graduated'],
            'roll_number' => ['sometimes', 'string', 'max:32'],
        ]);

        $student->update($validated);

        return response()->json(['data' => $student->fresh()]);
    }

    public function promote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'target_academic_year_id' => ['required', 'exists:academic_years,id'],
            'target_standard_id' => ['required', 'exists:standards,id'],
            'target_division_id' => ['required', 'exists:divisions,id'],
        ]);

        $updated = Student::whereIn('id', $validated['student_ids'])->update([
            'academic_year_id' => $validated['target_academic_year_id'],
            'standard_id' => $validated['target_standard_id'],
            'division_id' => $validated['target_division_id'],
        ]);

        return response()->json(['message' => "{$updated} student(s) promoted successfully."]);
    }
}
