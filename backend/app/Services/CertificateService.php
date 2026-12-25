<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\CertificateVerification;
use App\Models\Student;
use Illuminate\Support\Str;

class CertificateService
{
    public function issue(Student $student, string $type, ?int $issuedBy = null): Certificate
    {
        return Certificate::create([
            'school_id' => $student->school_id,
            'student_id' => $student->id,
            'type' => $type,
            'certificate_number' => 'CERT-' . strtoupper(Str::random(8)),
            'verification_code' => strtoupper(Str::random(12)),
            'issue_date' => now()->toDateString(),
            'status' => 'issued',
            'issued_by' => $issuedBy,
        ]);
    }

    public function verify(string $code, ?string $ipAddress = null): ?Certificate
    {
        $cert = Certificate::withoutGlobalScopes()
            ->where('verification_code', $code)
            ->with(['student.standard', 'student.division', 'school'])
            ->first();

        if ($cert) {
            CertificateVerification::create([
                'certificate_id' => $cert->id,
                'verified_at' => now(),
                'ip_address' => $ipAddress,
            ]);
        }

        return $cert;
    }
}
