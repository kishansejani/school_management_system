<?php

namespace App\Filament\Resources\Examinations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExaminationForm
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
                TextInput::make('name')
                    ->required(),
                Select::make('exam_type')
                    ->options([
            'unit_test' => 'Unit test',
            'midterm' => 'Midterm',
            'final' => 'Final',
            'practical' => 'Practical',
        ])
                    ->default('unit_test')
                    ->required(),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
