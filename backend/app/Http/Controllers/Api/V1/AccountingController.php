<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\Payment;
use App\Services\AccountingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function __construct(private readonly AccountingService $accountingService)
    {
    }

    public function accounts(): JsonResponse
    {
        return response()->json(['data' => ChartOfAccount::orderBy('code')->get()]);
    }

    public function summary(): JsonResponse
    {
        $totalIncome = (float) Payment::where('status', 'paid')->sum('total_amount');
        $totalExpense = (float) Expense::sum('amount');

        return response()->json([
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'net_profit_loss' => round($totalIncome - $totalExpense, 2),
        ]);
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'expense_date' => ['required', 'date'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['approved_by'] = $request->user()->id;
        $expense = Expense::create($validated);

        return response()->json(['data' => $expense], 201);
    }

    public function storeJournal(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'entry_date' => ['required', 'date'],
            'memo' => ['required', 'string'],
            'lines' => ['required', 'array', 'min:2'],
            'lines.*.account_id' => ['required', 'exists:chart_of_accounts,id'],
            'lines.*.debit' => ['numeric', 'min:0'],
            'lines.*.credit' => ['numeric', 'min:0'],
        ]);

        $journal = $this->accountingService->postJournalEntry(
            (int) $request->user()->school_id,
            $validated['entry_date'],
            $validated['memo'],
            $validated['lines']
        );

        return response()->json(['data' => $journal], 201);
    }
}
