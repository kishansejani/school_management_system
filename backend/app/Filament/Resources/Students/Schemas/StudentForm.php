<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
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
                        ->icon('heroicon-o-user')
                        ->description('Student photo & identity')
                        ->schema([
                            Section::make('Student Photo')
                                ->description('JPG or PNG, up to 5 MB.')
                                ->schema([
                                    FileUpload::make('photo_path')
                                        ->label('Upload Photo')
                                        ->image()
                                        ->avatar()
                                        ->disk('public')
                                        ->directory('students'),
                                ]),
                            Section::make('Basic Information')
                                ->columns(2)
                                ->schema([
                                    Select::make('academic_year_id')
                                        ->label('Academic Year')
                                        ->relationship('academicYear', 'name')
                                        ->required(),
                                    TextInput::make('first_name')
                                        ->label('First Name')
                                        ->placeholder('e.g. Aarav')
                                        ->required()
                                        ->maxLength(100),
                                    TextInput::make('last_name')
                                        ->label('Last Name')
                                        ->placeholder('e.g. Patel')
                                        ->required()
                                        ->maxLength(100),
                                    TextInput::make('admission_number')
                                        ->label('Student ID / Admission #')
                                        ->placeholder('e.g. STU-2026-001')
                                        ->required()
                                        ->maxLength(50),
                                    TextInput::make('roll_number')
                                        ->label('Roll Number')
                                        ->placeholder('e.g. 12')
                                        ->maxLength(30),
                                ]),
                        ]),

                    Step::make('Enrollment')
                        ->icon('heroicon-o-academic-cap')
                        ->description('Grade, class & personal details')
                        ->schema([
                            Section::make('Identity & Enrollment')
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
                                        ->placeholder('e.g. O+')
                                        ->maxLength(15),
                                ]),
                        ]),

                    Step::make('Address')
                        ->icon('heroicon-o-map-pin')
                        ->description('Contact & mailing address')
                        ->schema([
                            Section::make('Account & Address')
                                ->columns(2)
                                ->schema([
                                    Select::make('user_id')
                                        ->label('Linked Student Account')
                                        ->relationship('user', 'name')
                                        ->searchable(),
                                    TextInput::make('emergency_contact')
                                        ->label('Emergency Contact')
                                        ->placeholder('e.g. +91 98765 43210')
                                        ->tel()
                                        ->maxLength(30),
                                    Textarea::make('address')
                                        ->label('Mailing Address')
                                        ->placeholder('e.g. 123 Main St, City, State, Zip')
                                        ->rows(3)
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
