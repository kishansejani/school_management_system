<?php

namespace App\Services;

use App\Models\QrScanLog;
use App\Models\Student;
use App\Models\StudentQrCode;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QrCodeService
{
    public function getOrCreateForStudent(Student $student): StudentQrCode
    {
        $active = StudentQrCode::withoutGlobalScopes()
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->first();

        if ($active) {
            return $active;
        }

        return $this->regenerate($student);
    }

    public function regenerate(Student $student): StudentQrCode
    {
        return DB::transaction(function () use ($student) {
            StudentQrCode::withoutGlobalScopes()
                ->where('student_id', $student->id)
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'revoked_at' => now(),
                ]);

            $raw = Str::uuid()->toString() . '|' . $student->school_id . '|' . $student->id;
            $token = hash_hmac('sha256', $raw, (string) config('app.key'));

            return StudentQrCode::create([
                'school_id' => $student->school_id,
                'student_id' => $student->id,
                'token' => $token,
                'is_active' => true,
                'issued_at' => now(),
            ]);
        });
    }

    public function toSvg(string $token): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel' => QRCode::ECC_M,
        ]);

        return (new QRCode($options))->render($token);
    }

    public function scan(string $token, int $schoolId, int $scannedByUserId, string $scanType = 'entry', ?string $deviceInfo = null): array
    {
        $qr = StudentQrCode::where('school_id', $schoolId)
            ->where('token', $token)
            ->where('is_active', true)
            ->with('student.standard', 'student.division')
            ->first();

        if (! $qr || ! $qr->student) {
            return ['status' => 'invalid', 'message' => 'Invalid or revoked QR code.'];
        }

        // Duplicate accidental scan guard (within 2 minutes for same scan_type)
        $recent = QrScanLog::where('student_id', $qr->student_id)
            ->where('scan_type', $scanType)
            ->where('scanned_at', '>=', now()->subMinutes(2))
            ->exists();

        if ($recent) {
            return [
                'status' => 'duplicate',
                'message' => 'Duplicate scan ignored within 2 minutes.',
                'student' => $qr->student,
            ];
        }

        $log = QrScanLog::create([
            'school_id' => $schoolId,
            'student_id' => $qr->student_id,
            'qr_code_id' => $qr->id,
            'scanned_by' => $scannedByUserId,
            'scan_type' => $scanType,
            'scanned_at' => now(),
            'device_info' => $deviceInfo,
        ]);

        return [
            'status' => 'recorded',
            'log' => $log,
            'student' => $qr->student,
        ];
    }
}
