<?php

namespace App\Filament\Resources\AcademicYears\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Academic Year Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Academic Year (e.g. 2026-2027)')->required()->maxLength(50),
                        Toggle::make('is_current')->label('Current Active Year')->default(false),
                        DatePicker::make('start_date')->required(),
                        DatePicker::make('end_date')->required()->after('start_date'),
                    ]),
            ]);
    }
}
