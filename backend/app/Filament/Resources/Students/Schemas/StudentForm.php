<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Basics')
                        ->description('Student identity and photo')
                        ->columns(2)
                        ->schema([
                            FileUpload::make('photo_path')
                                ->label('Upload photo')
                                ->image()
                                ->avatar()
                                ->disk('public')
                                ->directory('students')
                                ->columnSpanFull(),
                            Select::make('school_id')
                                ->label('School')
                                ->relationship('school', 'name')
                                ->required(),
                            Select::make('academic_year_id')
                                ->label('Academic Year')
                                ->relationship('academicYear', 'name')
                                ->required(),
                            TextInput::make('first_name')
                                ->label('First Name')
                                ->required()
                                ->maxLength(100),
                            TextInput::make('last_name')
                                ->label('Last Name')
                                ->required()
                                ->maxLength(100),
                            TextInput::make('admission_number')
                                ->label('Student ID / Admission #')
                                ->required()
                                ->maxLength(50),
                            TextInput::make('roll_number')
                                ->label('Roll Number')
                                ->maxLength(30),
                        ]),

                    Step::make('Enrollment')
                        ->description('Identity, grade and class placement')
                        ->columns(2)
                        ->schema([
                            Select::make('gender')
                                ->label('Gender')
                                ->options([
                                    'male' => 'Male',
                                    'female' => 'Female',
                                    'other' => 'Other',
                                ])
                                ->default('male')
                                ->required(),
                            DatePicker::make('dob')
                                ->label('Date of Birth'),
                            Select::make('status')
                                ->label('Status')
                                ->options([
                                    'active' => 'Active',
                                    'inactive' => 'Inactive',
                                    'transferred' => 'Transferred',
                                    'graduated' => 'Graduated',
                                ])
                                ->default('active')
                                ->required(),
                            Select::make('standard_id')
                                ->label('Grade / Standard')
                                ->relationship('standard', 'name')
                                ->required(),
                            Select::make('division_id')
                                ->label('Class / Division')
                                ->relationship('division', 'name')
                                ->required(),
                            DatePicker::make('admission_date')
                                ->label('Admission Date'),
                            TextInput::make('blood_group')
                                ->label('Blood Group')
                                ->maxLength(15),
                        ]),

                    Step::make('Address')
                        ->description('Contact and mailing address')
                        ->columns(2)
                        ->schema([
                            Select::make('user_id')
                                ->label('Linked Student Account')
                                ->relationship('user', 'name')
                                ->searchable(),
                            TextInput::make('emergency_contact')
                                ->label('Emergency Contact')
                                ->tel()
                                ->maxLength(30),
                            Textarea::make('address')
                                ->label('Address Line')
                                ->placeholder('e.g. 123 Main St, City, State, Zip')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
