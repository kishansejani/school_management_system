<?php

namespace App\Filament\Resources\FeeStructures\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FeeStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                TextInput::make('academic_year_id')
                    ->required()
                    ->numeric(),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->required(),
                TextInput::make('division_id')
                    ->numeric(),
                TextInput::make('fee_category_id')
                    ->required()
                    ->numeric(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                DatePicker::make('due_date')
                    ->required(),
                TextInput::make('late_fee_per_day')
                    ->required()
                    ->numeric()
                    ->default(0.0),
            ]);
    }
}
