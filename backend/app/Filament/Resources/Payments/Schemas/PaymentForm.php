<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Division;
use App\Models\FeeInstallment;
use App\Models\Standard;
use App\Models\Student;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        Select::make('standard_filter')
                            ->label('Standard / Class')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                            ->dehydrated(false)
                            ->live()
                            ->afterStateHydrated(function (Select $component, $record): void {
                                if ($record?->student?->standard_id) {
                                    $component->state($record->student->standard_id);
                                }
                            })
                            ->afterStateUpdated(function (Set $set): void {
                                $set('division_filter', null);
                                $set('student_id', null);
                                $set('fee_installment_id', null);
                            }),

                        Select::make('division_filter')
                            ->label('Division')
                            ->options(function (Get $get, $record): array {
                                $sid = $get('standard_filter') ?? $record?->student?->standard_id;
                                if (! $sid) {
                                    return [];
                                }

                                return Division::where('standard_id', $sid)->orderBy('name')->pluck('name', 'id')->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('standard_filter') ?? $record?->student?->standard_id))
                            ->dehydrated(false)
                            ->live()
                            ->afterStateHydrated(function (Select $component, $record): void {
                                if ($record?->student?->division_id) {
                                    $component->state($record->student->division_id);
                                }
                            })
                            ->afterStateUpdated(function (Set $set): void {
                                $set('student_id', null);
                                $set('fee_installment_id', null);
                            }),

                        Select::make('student_id')
                            ->label('Student')
                            ->options(function (Get $get, $record): array {
                                $did = $get('division_filter') ?? $record?->student?->division_id;
                                if (! $did) {
                                    return [];
                                }

                                return Student::where('division_id', $did)
                                    ->orderBy('first_name')
                                    ->get()
                                    ->mapWithKeys(fn (Student $s) => [$s->id => "{$s->full_name} ({$s->admission_number})"])
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('division_filter') ?? $record?->student?->division_id))
                            ->live()
                            ->searchable()
                            ->required(),

                        Select::make('fee_installment_id')
                            ->label('Fee Installment')
                            ->options(function (Get $get, $record): array {
                                $sid = $get('student_id') ?? $record?->student_id;
                                if (! $sid) {
                                    return [];
                                }

                                return FeeInstallment::where('student_id', $sid)
                                    ->get()
                                    ->mapWithKeys(fn (FeeInstallment $i) => [
                                        $i->id => '#' . $i->id . ' (' . ($i->due_date?->format('d M Y') ?? 'No date') . ' - ₹' . $i->amount . ')',
                                    ])
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state) {
                                    $inst = FeeInstallment::find($state);
                                    if ($inst) {
                                        $set('total_amount', $inst->amount);
                                    }
                                }
                            })
                            ->searchable(),

                        TextInput::make('receipt_number')
                            ->label('Receipt Number')
                            ->default(fn () => 'RCP-' . strtoupper(Str::random(8)))
                            ->required(),

                        TextInput::make('total_amount')
                            ->label('Amount')
                            ->prefix('₹')
                            ->required()
                            ->numeric(),

                        Select::make('payment_method')
                            ->label('Payment Method')
                            ->options([
                                'cash' => 'Cash',
                                'upi' => 'UPI',
                                'card' => 'Card',
                                'netbanking' => 'Netbanking',
                                'cheque' => 'Cheque',
                            ])
                            ->default('cash')
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ])
                            ->default('pending')
                            ->required(),

                        TextInput::make('gateway')
                            ->label('Gateway (e.g. razorpay)')
                            ->placeholder('razorpay'),

                        TextInput::make('gateway_order_id')
                            ->label('Gateway Order ID'),

                        TextInput::make('gateway_payment_id')
                            ->label('Gateway Payment ID'),

                        DateTimePicker::make('paid_at')
                            ->label('Paid At'),
                    ]),
            ]);
    }
}
