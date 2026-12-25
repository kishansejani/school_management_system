<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Concerns\HasImportExport;
use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Division;
use App\Models\FeeInstallment;
use App\Models\Payment;
use App\Models\Standard;
use App\Models\Student;
use App\Services\RazorpayService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ListPayments extends ListRecords
{
    use HasImportExport;

    protected static string $resource = PaymentResource::class;

    public function getFooter(): ?View
    {
        return view('filament.resources.payments.razorpay-checkout');
    }

    public function verifyRazorpayPayment(int $paymentId, string $gatewayPaymentId, string $signature = ''): void
    {
        $payment = Payment::find($paymentId);
        if (! $payment) {
            return;
        }

        $service = app(RazorpayService::class);
        if ($signature !== '' && ! $service->verifySignature($payment->school_id, (string) $payment->gateway_order_id, $gatewayPaymentId, $signature)) {
            Notification::make()->title('Invalid Razorpay signature')->danger()->send();

            return;
        }

        if ($payment->status === 'paid') {
            Notification::make()->title('Payment already verified')->success()->send();

            return;
        }

        $service->capturePayment($payment, $gatewayPaymentId, [
            'razorpay_payment_id' => $gatewayPaymentId,
            'razorpay_signature' => $signature,
        ]);

        Notification::make()
            ->title("Payment Verified & Captured (Receipt: {$payment->receipt_number})")
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('pay_razorpay')
                ->label('Pay with Razorpay')
                ->icon('heroicon-o-credit-card')
                ->color('primary')
                ->modalHeading('Online Fee Payment (Razorpay)')
                ->modalSubmitActionLabel('Proceed to Pay')
                ->modalWidth('2xl')
                ->form([
                    Grid::make(2)
                        ->schema([
                            Select::make('standard_filter')
                                ->label('Standard / Class')
                                ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                                ->live()
                                ->afterStateUpdated(function (Set $set): void {
                                    $set('division_filter', null);
                                    $set('student_id', null);
                                    $set('fee_installment_id', null);
                                }),

                            Select::make('division_filter')
                                ->label('Division')
                                ->options(fn (Get $get) => $get('standard_filter')
                                    ? Division::where('standard_id', $get('standard_filter'))->orderBy('name')->pluck('name', 'id')->toArray()
                                    : [])
                                ->disabled(fn (Get $get) => blank($get('standard_filter')))
                                ->live()
                                ->afterStateUpdated(function (Set $set): void {
                                    $set('student_id', null);
                                    $set('fee_installment_id', null);
                                }),

                            Select::make('student_id')
                                ->label('Student')
                                ->options(fn (Get $get) => $get('division_filter')
                                    ? Student::where('division_id', $get('division_filter'))
                                        ->orderBy('first_name')
                                        ->get()
                                        ->mapWithKeys(fn (Student $s) => [$s->id => "{$s->full_name} ({$s->admission_number})"])
                                        ->toArray()
                                    : [])
                                ->disabled(fn (Get $get) => blank($get('division_filter')))
                                ->live()
                                ->searchable()
                                ->required()
                                ->afterStateUpdated(fn (Set $set) => $set('fee_installment_id', null)),

                            Select::make('fee_installment_id')
                                ->label('Fee Installment (Optional)')
                                ->options(fn (Get $get) => $get('student_id')
                                    ? FeeInstallment::where('student_id', $get('student_id'))
                                        ->where('status', '!=', 'paid')
                                        ->get()
                                        ->mapWithKeys(fn (FeeInstallment $i) => [
                                            $i->id => '#' . $i->id . ' (' . ($i->due_date?->format('d M Y') ?? 'Due') . ' - ₹' . $i->amount . ')',
                                        ])
                                        ->toArray()
                                    : [])
                                ->live()
                                ->afterStateUpdated(function (Set $set, $state): void {
                                    if ($state) {
                                        $inst = FeeInstallment::find($state);
                                        if ($inst) {
                                            $set('amount', $inst->amount);
                                        }
                                    }
                                }),

                            TextInput::make('amount')
                                ->label('Amount (₹)')
                                ->numeric()
                                ->minValue(1)
                                ->prefix('₹')
                                ->required(),

                            Select::make('payment_method')
                                ->label('Preferred Method')
                                ->options([
                                    'card' => 'Card (Credit / Debit)',
                                    'upi' => 'UPI / QR',
                                    'netbanking' => 'Netbanking',
                                ])
                                ->default('card')
                                ->required(),
                        ]),
                ])
                ->action(function (array $data): void {
                    $student = Student::findOrFail($data['student_id']);
                    $schoolId = Auth::user()?->school_id ?? $student->school_id;
                    $receiptNumber = 'RCP-' . strtoupper(Str::random(8));

                    try {
                        $orderInfo = app(RazorpayService::class)->createOrder($schoolId, (float) $data['amount'], $receiptNumber);
                    } catch (\Throwable $e) {
                        Notification::make()->title('Razorpay Error: ' . $e->getMessage())->danger()->send();

                        return;
                    }

                    if (! $orderInfo['live_order']) {
                        Notification::make()
                            ->title('Razorpay keys not configured')
                            ->body('Go to Theme Settings -> Razorpay Payment Gateway and enter your Razorpay Key ID & Secret first.')
                            ->warning()
                            ->send();

                        return;
                    }

                    $payment = Payment::create([
                        'school_id' => $schoolId,
                        'student_id' => $student->id,
                        'fee_installment_id' => $data['fee_installment_id'] ?? null,
                        'receipt_number' => $receiptNumber,
                        'total_amount' => $data['amount'],
                        'payment_method' => $data['payment_method'] ?? 'card',
                        'gateway' => 'razorpay',
                        'gateway_order_id' => $orderInfo['order_id'],
                        'status' => 'pending',
                    ]);

                    $this->dispatch('open-razorpay-checkout', [
                        'key' => $orderInfo['key_id'],
                        'order_id' => $orderInfo['order_id'],
                        'amount_paise' => $orderInfo['amount_paise'],
                        'payment_id' => $payment->id,
                        'receipt_number' => $receiptNumber,
                        'student_name' => $student->full_name,
                        'school_name' => Auth::user()?->school?->name ?? 'School Management System',
                    ]);
                }),

            ...$this->getImportExportActions(),
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Pending')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending')),
            'paid' => Tab::make('Paid')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'paid')),
            'failed' => Tab::make('Failed')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'failed')),
            'refunded' => Tab::make('Refunded')->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'refunded')),
        ];
    }
}
