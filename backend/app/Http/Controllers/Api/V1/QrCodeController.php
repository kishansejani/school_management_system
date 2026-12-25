<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\QrScanLog;
use App\Models\Student;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCodeService)
    {
    }

    public function show(Student $student): JsonResponse
    {
        $qr = $this->qrCodeService->getOrCreateForStudent($student);

        return response()->json([
            'student' => $student->load(['standard', 'division', 'school:id,name,code,logo_path']),
            'qr_token' => $qr->token,
            'issued_at' => $qr->issued_at,
            'svg' => $this->qrCodeService->toSvg($qr->token),
        ]);
    }

    public function regenerate(Student $student): JsonResponse
    {
        $qr = $this->qrCodeService->regenerate($student);

        return response()->json([
            'message' => 'QR code regenerated and previous token revoked.',
            'qr_token' => $qr->token,
            'issued_at' => $qr->issued_at,
        ]);
    }

    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'scan_type' => ['sometimes', 'in:entry,exit'],
            'device_info' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $result = $this->qrCodeService->scan(
            $validated['token'],
            (int) $user->school_id,
            $user->id,
            $validated['scan_type'] ?? 'entry',
            $validated['device_info'] ?? $request->userAgent()
        );

        $statusCode = match ($result['status']) {
            'invalid' => 404,
            'duplicate' => 409,
            default => 200,
        };

        return response()->json($result, $statusCode);
    }

    public function logs(Request $request): JsonResponse
    {
        $logs = QrScanLog::with(['student:id,first_name,last_name,admission_number', 'scanner:id,name'])
            ->orderByDesc('scanned_at')
            ->paginate($request->integer('per_page', 20));

        return response()->json($logs);
    }
}
