<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FeeInstallment;
use App\Models\Payment;
use App\Models\Transaction;
use App\Services\AccountingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FeePaymentController extends Controller
{
    public function __construct(private readonly AccountingService $accountingService)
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

        $orderId = 'ORD-' . strtoupper(Str::random(10));

        $payment = Payment::create([
            'student_id' => $validated['student_id'],
            'fee_installment_id' => $validated['fee_installment_id'] ?? null,
            'receipt_number' => 'RCP-' . strtoupper(Str::random(8)),
            'total_amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'upi',
            'gateway' => $validated['gateway'] ?? 'razorpay',
            'gateway_order_id' => $orderId,
            'status' => 'pending',
        ]);

        return response()->json(['data' => $payment], 201);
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
            $config = app(\App\Services\ThemeService::class)->getRazorpayConfig($payment->school_id);
            $secret = $config['razorpay_key_secret'] ?? '';
            $expected = hash_hmac('sha256', $payment->gateway_order_id . '|' . $validated['gateway_payment_id'], $secret);
            if (! hash_equals($expected, $validated['razorpay_signature'])) {
                return response()->json(['message' => 'Invalid Razorpay signature.'], 422);
            }
        }

        if ($payment->status === 'paid') {
            return response()->json(['message' => 'Payment already verified.', 'data' => $payment]);
        }

        if (Payment::where('gateway_payment_id', $validated['gateway_payment_id'])->exists()) {
            return response()->json(['message' => 'Duplicate gateway payment ID rejected.'], 409);
        }

        DB::transaction(function () use ($payment, $validated) {
            $payment->update([
                'gateway_payment_id' => $validated['gateway_payment_id'],
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            Transaction::create([
                'school_id' => $payment->school_id,
                'payment_id' => $payment->id,
                'transaction_ref' => $validated['gateway_payment_id'],
                'payload' => $validated,
                'status' => 'captured',
            ]);

            if ($payment->fee_installment_id) {
                $inst = FeeInstallment::find($payment->fee_installment_id);
                if ($inst) {
                    $newPaid = (float) $inst->paid_amount + (float) $payment->total_amount;
                    $netDue = (float) $inst->amount - (float) $inst->discount + (float) $inst->late_fee;
                    $inst->update([
                        'paid_amount' => $newPaid,
                        'status' => $newPaid >= $netDue ? 'paid' : 'partial',
                    ]);
                }
            }

            $this->accountingService->postFeePayment($payment);
        });

        return response()->json(['message' => 'Payment verified and recorded in accounting.', 'data' => $payment->fresh()]);
    }
}
