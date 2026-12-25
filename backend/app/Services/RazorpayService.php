<?php

namespace App\Services;

use App\Models\FeeInstallment;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class RazorpayService
{
    public function __construct(
        private readonly ThemeService $themeService,
        private readonly AccountingService $accountingService,
    ) {}

    /**
     * Create a Razorpay order via REST API when keys are configured; otherwise fall back to a local reference.
     */
    public function createOrder(?int $schoolId, float $amount, string $receiptNumber): array
    {
        $config = $this->themeService->getRazorpayConfig($schoolId);
        $keyId = trim((string) ($config['razorpay_key_id'] ?? ''));
        $keySecret = trim((string) ($config['razorpay_key_secret'] ?? ''));
        $amountPaise = (int) round($amount * 100);

        if ($keyId !== '' && $keySecret !== '') {
            $response = Http::withBasicAuth($keyId, $keySecret)
                ->timeout(15)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $amountPaise,
                    'currency' => 'INR',
                    'receipt' => $receiptNumber,
                    'payment_capture' => 1,
                ]);

            if ($response->successful() && $response->json('id')) {
                return [
                    'order_id' => $response->json('id'),
                    'key_id' => $keyId,
                    'amount_paise' => $amountPaise,
                    'live_order' => true,
                ];
            }

            throw new \RuntimeException($response->json('error.description') ?? 'Unable to create Razorpay order.');
        }

        return [
            'order_id' => 'ORD-' . strtoupper(Str::random(10)),
            'key_id' => '',
            'amount_paise' => $amountPaise,
            'live_order' => false,
        ];
    }

    public function verifySignature(?int $schoolId, string $orderId, string $paymentId, string $signature): bool
    {
        $config = $this->themeService->getRazorpayConfig($schoolId);
        $secret = (string) ($config['razorpay_key_secret'] ?? '');
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

        return hash_equals($expected, $signature);
    }

    public function capturePayment(Payment $payment, string $gatewayPaymentId, array $payload = []): Payment
    {
        DB::transaction(function () use ($payment, $gatewayPaymentId, $payload) {
            $payment->update([
                'gateway_payment_id' => $gatewayPaymentId,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            Transaction::create([
                'school_id' => $payment->school_id,
                'payment_id' => $payment->id,
                'transaction_ref' => $gatewayPaymentId,
                'payload' => $payload,
                'status' => 'captured',
            ]);

            if ($payment->fee_installment_id) {
                $inst = FeeInstallment::find($payment->fee_installment_id);
                if ($inst) {
                    $inst->update([
                        'paid_amount' => $inst->amount,
                        'status' => 'paid',
                    ]);
                }
            }

            $this->accountingService->postFeePayment($payment);
        });

        return $payment->fresh();
    }
}
