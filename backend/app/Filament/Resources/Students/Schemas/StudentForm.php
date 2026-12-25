<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name'),
                Select::make('academic_year_id')
                    ->relationship('academicYear', 'name')
                    ->required(),
                Select::make('standard_id')
                    ->relationship('standard', 'name')
                    ->required(),
                Select::make('division_id')
                    ->relationship('division', 'name')
                    ->required(),
                TextInput::make('admission_number')
                    ->required(),
                TextInput::make('roll_number'),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name')
                    ->required(),
                DatePicker::make('dob'),
                Select::make('gender')
                    ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                    ->default('male')
                    ->required(),
                TextInput::make('blood_group'),
                TextInput::make('photo_path'),
                TextInput::make('emergency_contact'),
                Textarea::make('address')
                    ->columnSpanFull(),
                DatePicker::make('admission_date'),
                Select::make('status')
                    ->options([
            'active' => 'Active',
            'inactive' => 'Inactive',
            'transferred' => 'Transferred',
            'graduated' => 'Graduated',
        ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
