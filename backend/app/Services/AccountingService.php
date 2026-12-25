<?php

namespace App\Services;

use App\Models\AccountingEntry;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AccountingService
{
    public function postJournalEntry(
        int $schoolId,
        string $date,
        string $memo,
        array $lines,
        ?string $referenceType = null,
        ?int $referenceId = null,
        string $voucherType = 'journal'
    ): JournalEntry {
        $totalDebit = collect($lines)->sum('debit');
        $totalCredit = collect($lines)->sum('credit');

        if (round($totalDebit, 2) !== round($totalCredit, 2) || $totalDebit <= 0) {
            throw new InvalidArgumentException('Double-entry validation failed: total debit must equal total credit.');
        }

        return DB::transaction(function () use ($schoolId, $date, $memo, $lines, $referenceType, $referenceId, $voucherType, $totalDebit) {
            $voucher = Voucher::create([
                'school_id' => $schoolId,
                'voucher_number' => 'VCH-' . strtoupper(Str::random(8)),
                'type' => $voucherType,
                'date' => $date,
                'total_amount' => $totalDebit,
                'narration' => $memo,
            ]);

            $journal = JournalEntry::create([
                'school_id' => $schoolId,
                'voucher_id' => $voucher->id,
                'entry_date' => $date,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'memo' => $memo,
            ]);

            foreach ($lines as $line) {
                AccountingEntry::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $line['account_id'],
                    'debit' => $line['debit'] ?? 0,
                    'credit' => $line['credit'] ?? 0,
                ]);
            }

            return $journal->load('lines');
        });
    }

    public function postFeePayment(Payment $payment): void
    {
        if (Receipt::where('payment_id', $payment->id)->exists()) {
            return; // Prevent duplicate accounting/receipt entries
        }

        Receipt::create([
            'school_id' => $payment->school_id,
            'payment_id' => $payment->id,
            'receipt_number' => $payment->receipt_number,
            'amount' => $payment->total_amount,
            'issued_at' => $payment->paid_at ?? now(),
        ]);

        $cashAccount = ChartOfAccount::firstOrCreate(
            ['school_id' => $payment->school_id, 'code' => '1001'],
            ['name' => 'Cash & Bank', 'type' => 'asset']
        );

        $feeIncomeAccount = ChartOfAccount::firstOrCreate(
            ['school_id' => $payment->school_id, 'code' => '4001'],
            ['name' => 'Student Fee Income', 'type' => 'income']
        );

        $this->postJournalEntry(
            $payment->school_id,
            now()->toDateString(),
            "Fee Receipt {$payment->receipt_number}",
            [
                ['account_id' => $cashAccount->id, 'debit' => (float) $payment->total_amount, 'credit' => 0],
                ['account_id' => $feeIncomeAccount->id, 'debit' => 0, 'credit' => (float) $payment->total_amount],
            ],
            Payment::class,
            $payment->id,
            'receipt'
        );
    }
}
