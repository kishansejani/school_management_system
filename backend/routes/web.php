<?php

use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('/verify-certificate/{code}', function (string $code, Request $request, CertificateService $service) {
    $certificate = $service->verify($code, $request->ip());

    if (! $certificate) {
        return response()->json(['valid' => false, 'message' => 'Certificate not found.'], 404);
    }

    return response()->json([
        'valid' => $certificate->status === 'issued',
        'certificate_number' => $certificate->certificate_number,
        'type' => $certificate->type,
        'status' => $certificate->status,
        'issue_date' => $certificate->issue_date?->toDateString(),
        'student_name' => $certificate->student?->full_name,
        'school_name' => $certificate->school?->name,
    ]);
});
