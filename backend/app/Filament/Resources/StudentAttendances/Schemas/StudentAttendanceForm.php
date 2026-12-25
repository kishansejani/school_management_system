<?php

namespace App\Filament\Resources\StudentAttendances\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentAttendanceForm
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
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->required(),
                Select::make('division_id')
                    ->relationship('division', 'name')
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                Select::make('status')
                    ->options([
            'present' => 'Present',
            'absent' => 'Absent',
            'late' => 'Late',
            'half_day' => 'Half day',
            'on_leave' => 'On leave',
        ])
                    ->default('present')
                    ->required(),
                TimePicker::make('arrival_time'),
                Toggle::make('is_late')
                    ->required(),
                TextInput::make('marked_by')
                    ->numeric(),
                TextInput::make('remarks'),
            ]);
    }
}
