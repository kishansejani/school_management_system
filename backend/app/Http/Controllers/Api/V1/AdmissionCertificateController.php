<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AdmissionApplication;
use App\Models\Certificate;
use App\Models\School;
use App\Models\Student;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdmissionCertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificateService)
    {
    }

    public function submitAdmission(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'school_code' => ['required', 'exists:schools,code'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'standard_id' => ['required', 'exists:standards,id'],
            'student_data' => ['required', 'array'],
            'parent_data' => ['required', 'array'],
        ]);

        $school = School::where('code', $validated['school_code'])->firstOrFail();

        $app = AdmissionApplication::withoutGlobalScopes()->create([
            'school_id' => $school->id,
            'academic_year_id' => $validated['academic_year_id'],
            'standard_id' => $validated['standard_id'],
            'application_number' => 'APP-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'student_data' => $validated['student_data'],
            'parent_data' => $validated['parent_data'],
            'status' => 'submitted',
        ]);

        return response()->json(['data' => $app], 201);
    }

    public function admissionIndex(): JsonResponse
    {
        return response()->json([
            'data' => AdmissionApplication::with('standard:id,name')->orderByDesc('created_at')->paginate(15),
        ]);
    }

    public function reviewAdmission(Request $request, AdmissionApplication $application): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:under_review,documents_required,approved,rejected'],
            'remarks' => ['nullable', 'string'],
        ]);

        $application->update($validated);

        return response()->json(['data' => $application->fresh()]);
    }

    public function issueCertificate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'type' => ['required', 'in:bonafide,leaving,transfer,character,study,id_card'],
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $cert = $this->certificateService->issue($student, $validated['type'], $request->user()->id);

        return response()->json(['data' => $cert], 201);
    }

    public function verifyCertificate(string $code, Request $request): JsonResponse
    {
        $cert = $this->certificateService->verify($code, $request->ip());

        if (! $cert) {
            return response()->json(['valid' => false, 'message' => 'Certificate not found.'], 404);
        }

        return response()->json(['valid' => $cert->status === 'issued', 'data' => $cert]);
    }
}
