<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FeeInstallment;
use App\Models\Payment;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeePaymentController extends Controller
{
    public function __construct(private readonly RazorpayService $razorpayService)
    {
    }

    public function dues(Request $request): JsonResponse
    {
        $dues = FeeInstallment::with(['structure.category', 'student:id,first_name,last_name,admission_number'])
            ->when($request->filled('student_id'), fn ($q) => $q->where('student_id', $request->integer('student_id')))
            ->orderBy('due_date')
            ->get();

        return response()->json(['data' => $dues]);
    }

    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_installment_id' => ['nullable', 'exists:fee_installments,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['sometimes', 'in:cash,upi,card,netbanking,cheque'],
            'gateway' => ['nullable', 'string', 'max:50'],
        ]);

        $receiptNumber = 'RCP-' . strtoupper(Str::random(8));
        $schoolId = $request->user()?->school_id;
        $orderInfo = $this->razorpayService->createOrder($schoolId, (float) $validated['amount'], $receiptNumber);

        $payment = Payment::create([
            'student_id' => $validated['student_id'],
            'fee_installment_id' => $validated['fee_installment_id'] ?? null,
            'receipt_number' => $receiptNumber,
            'total_amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'upi',
            'gateway' => $validated['gateway'] ?? 'razorpay',
            'gateway_order_id' => $orderInfo['order_id'],
            'status' => 'pending',
        ]);

        return response()->json([
            'data' => $payment,
            'razorpay_key_id' => $orderInfo['key_id'],
            'amount_paise' => $orderInfo['amount_paise'],
        ], 201);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_id' => ['required', 'exists:payments,id'],
            'gateway_payment_id' => ['required', 'string', 'max:120'],
            'razorpay_signature' => ['nullable', 'string'],
        ]);

        $payment = Payment::findOrFail($validated['payment_id']);

        if (! empty($validated['razorpay_signature'])) {
            $valid = $this->razorpayService->verifySignature(
                $payment->school_id,
                (string) $payment->gateway_order_id,
                $validated['gateway_payment_id'],
                $validated['razorpay_signature'],
            );

            if (! $valid) {
                return response()->json(['message' => 'Invalid Razorpay signature.'], 422);
            }
        }

        if ($payment->status === 'paid') {
            return response()->json(['message' => 'Payment already verified.', 'data' => $payment]);
        }

        if (Payment::where('gateway_payment_id', $validated['gateway_payment_id'])->exists()) {
            return response()->json(['message' => 'Duplicate gateway payment ID rejected.'], 409);
        }

        $payment = $this->razorpayService->capturePayment($payment, $validated['gateway_payment_id'], $validated);

        return response()->json(['data' => $payment]);
    }
}
