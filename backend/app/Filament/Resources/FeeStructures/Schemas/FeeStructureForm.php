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
                Select::make('academic_year_id')
                    ->label('Academic Year')
                    ->options(fn () => \App\Models\AcademicYear::pluck('name', 'id')->toArray())
                    ->required()
                    ->searchable(),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->required(),
                Select::make('division_id')
                    ->label('Division')
                    ->options(fn () => \App\Models\Division::pluck('name', 'id')->toArray())
                    ->searchable(),
                Select::make('fee_category_id')
                    ->label('Fee Category')
                    ->options(fn () => \App\Models\FeeCategory::pluck('name', 'id')->toArray())
                    ->required()
                    ->searchable(),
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
