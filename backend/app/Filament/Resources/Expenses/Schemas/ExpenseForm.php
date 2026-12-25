<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('expense_category_id')
                    ->label('Expense Category')
                    ->options(fn () => \App\Models\ExpenseCategory::pluck('name', 'id')->toArray())
                    ->required()
                    ->searchable(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                DatePicker::make('expense_date')
                    ->required(),
                TextInput::make('vendor'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('voucher_number'),
                TextInput::make('approved_by')
                    ->numeric(),
            ]);
    }
}
