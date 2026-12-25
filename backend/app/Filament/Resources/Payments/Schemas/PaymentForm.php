<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                Select::make('fee_installment_id')
                    ->label('Fee Installment')
                    ->options(fn () => \App\Models\FeeInstallment::all()->mapWithKeys(fn ($i) => [
                        $i->id => '#' . $i->id . ' (' . ($i->due_date?->format('d M Y') ?? 'No date') . ' - ₹' . $i->amount . ')',
                    ])->toArray())
                    ->searchable(),
                TextInput::make('receipt_number')
                    ->required(),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                Select::make('payment_method')
                    ->options([
            'cash' => 'Cash',
            'upi' => 'Upi',
            'card' => 'Card',
            'netbanking' => 'Netbanking',
            'cheque' => 'Cheque',
        ])
                    ->default('cash')
                    ->required(),
                TextInput::make('gateway'),
                TextInput::make('gateway_order_id'),
                TextInput::make('gateway_payment_id'),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'])
                    ->default('pending')
                    ->required(),
                DateTimePicker::make('paid_at'),
            ]);
    }
}
