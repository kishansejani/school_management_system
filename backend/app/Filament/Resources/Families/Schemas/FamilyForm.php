<?php

namespace App\Filament\Resources\Families\Schemas;

use App\Models\AcademicYear;
use App\Models\Division;
use App\Models\Standard;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class FamilyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Family')
                        ->icon('heroicon-o-home')
                        ->schema([
                            Section::make('Family Information')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('family_name')
                                        ->label('Family Name')
                                        ->placeholder('e.g. Patel Family')
                                        ->required()
                                        ->maxLength(150),
                                    TextInput::make('family_nickname')
                                        ->label('Family Nickname')
                                        ->placeholder('Optional nickname')
                                        ->maxLength(100),
                                    TextInput::make('account_number')
                                        ->label('Account #')
                                        ->placeholder('Auto-generated if blank')
                                        ->maxLength(50),
                                    TextInput::make('home_phone')
                                        ->label('Home Phone')
                                        ->placeholder('e.g. (555) 123-4567')
                                        ->tel()
                                        ->maxLength(30),
                                    Select::make('account_status')
                                        ->label('Status')
                                        ->options([
                                            'active' => 'Active',
                                            'inactive' => 'Inactive',
                                            'pending' => 'Pending',
                                        ])
                                        ->default('active'),
                                    Select::make('account_type')
                                        ->label('Account Type')
                                        ->options([
                                            'regular' => 'Family (Regular)',
                                            'staff' => 'Staff',
                                            'scholarship' => 'Scholarship',
                                        ])
                                        ->default('regular'),
                                    Select::make('primary_language')
                                        ->label('Primary Language')
                                        ->options(['english' => 'English'])
                                        ->default('english'),
                                    Toggle::make('waive_processing_fees')
                                        ->label('Waive Processing Fees')
                                        ->inline(false)
                                        ->default(false),
                                ]),
                            Section::make('Home Address')
                                ->columns(2)
                                ->schema([
                                    TextInput::make('street_address')
                                        ->label('Street Address')
                                        ->placeholder('e.g. 123 Main St')
                                        ->columnSpanFull(),
                                    TextInput::make('apartment_unit')
                                        ->label('Apartment / Unit')
                                        ->placeholder('e.g. Apt 4B')
                                        ->columnSpanFull(),
                                    TextInput::make('city')->label('City')->placeholder('e.g. Ahmedabad'),
                                    TextInput::make('state')->label('State')->placeholder('e.g. Gujarat'),
                                    TextInput::make('zip_code')->label('Zip Code')->placeholder('e.g. 380001'),
                                    TextInput::make('country')->label('Country')->default('India'),
                                ]),
                        ]),

                    Step::make('Parents')
                        ->icon('heroicon-o-users')
                        ->schema([
                            Repeater::make('parents')
                                ->label('Parent Information')
                                ->addActionLabel('Add Another Parent')
                                ->defaultItems(1)
                                ->itemLabel(fn (array $state): string => trim(($state['relationship'] ?? 'Parent') . ': ' . ($state['first_name'] ?? '') . ' ' . ($state['last_name'] ?? '')))
                                ->columns(2)
                                ->schema([
                                    Select::make('relationship')
                                        ->label('Relationship')
                                        ->options([
                                            'Father' => 'Father',
                                            'Mother' => 'Mother',
                                            'Guardian' => 'Guardian',
                                        ])
                                        ->default('Father')
                                        ->required(),
                                    Select::make('title')
                                        ->label('Title')
                                        ->options(['Mr.' => 'Mr.', 'Mrs.' => 'Mrs.', 'Ms.' => 'Ms.', 'Dr.' => 'Dr.'])
                                        ->default('Mr.'),
                                    TextInput::make('first_name')->label('First Name')->required()->maxLength(80),
                                    TextInput::make('last_name')->label('Last Name')->required()->maxLength(80),
                                    TextInput::make('suffix')->label('Suffix')->maxLength(20),
                                    DatePicker::make('dob')->label('Date of Birth'),
                                    TextInput::make('cell_phone')->label('Cell Phone')->tel()->maxLength(30),
                                    TextInput::make('email')->label('Email')->email()->required()->maxLength(120),
                                    TextInput::make('password')
                                        ->label('Login Password')
                                        ->password()
                                        ->revealable()
                                        ->placeholder('Default: admin@123 if left blank')
                                        ->minLength(6),
                                    TextInput::make('occupation')->label('Occupation')->maxLength(100),
                                    TextInput::make('job_title')->label('Job Title')->maxLength(100),
                                    TextInput::make('employer')->label('Employer')->maxLength(100),
                                    Select::make('marital_status')
                                        ->label('Marital Status')
                                        ->options([
                                            'married' => 'Married',
                                            'single' => 'Single',
                                            'divorced' => 'Divorced',
                                            'widowed' => 'Widowed',
                                        ])
                                        ->default('married'),
                                    Toggle::make('use_family_address')
                                        ->label('Use Family Address')
                                        ->default(true)
                                        ->live(),
                                    Textarea::make('address')
                                        ->label('Parent Address')
                                        ->rows(2)
                                        ->columnSpanFull()
                                        ->visible(fn (Get $get): bool => ! (bool) $get('use_family_address')),
                                ]),
                        ]),

                    Step::make('Students')
                        ->icon('heroicon-o-academic-cap')
                        ->schema([
                            Repeater::make('students_list')
                                ->label('Student Information')
                                ->addActionLabel('Add Student')
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): string => trim(($state['first_name'] ?? 'New') . ' ' . ($state['last_name'] ?? 'Student')))
                                ->columns(2)
                                ->schema([
                                    TextInput::make('first_name')->label('First Name')->required()->maxLength(100),
                                    TextInput::make('last_name')->label('Last Name')->required()->maxLength(100),
                                    TextInput::make('middle_name')->label('Middle Name')->maxLength(100),
                                    Select::make('gender')
                                        ->label('Gender')
                                        ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
                                        ->default('male')
                                        ->required(),
                                    DatePicker::make('dob')->label('Date of Birth'),
                                    TextInput::make('admission_number')
                                        ->label('Student ID / Admission #')
                                        ->placeholder('Auto-generated if blank')
                                        ->maxLength(50),
                                    TextInput::make('roll_number')->label('Roll Number')->maxLength(30),
                                    TextInput::make('school_phone')->label('School Phone')->tel()->maxLength(30),
                                    TextInput::make('student_email')->label('Student Email')->email()->maxLength(120),
                                    TextInput::make('blood_group')->label('Blood Group')->maxLength(15),
                                    Select::make('academic_year_id')
                                        ->label('Academic Year')
                                        ->options(fn () => AcademicYear::pluck('name', 'id')->toArray())
                                        ->required(),
                                    Select::make('standard_id')
                                        ->label('Grade / Standard')
                                        ->options(fn () => Standard::pluck('name', 'id')->toArray())
                                        ->required(),
                                    Select::make('division_id')
                                        ->label('Class / Division')
                                        ->options(fn () => Division::pluck('name', 'id')->toArray())
                                        ->required(),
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
                                    Textarea::make('medical_notes')->label('Medical Notes')->rows(2),
                                    Textarea::make('allergies')->label('Allergies')->rows(2),
                                    Toggle::make('use_family_address')
                                        ->label('Use Family Address')
                                        ->default(true)
                                        ->live()
                                        ->columnSpanFull(),
                                    Textarea::make('address')
                                        ->label('Student Address')
                                        ->rows(2)
                                        ->columnSpanFull()
                                        ->visible(fn (Get $get): bool => ! (bool) $get('use_family_address')),
                                ]),
                        ]),

                    Step::make('Relatives')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            Repeater::make('relatives')
                                ->label('Relative Information')
                                ->addActionLabel('Add Another Relative')
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): string => trim(($state['relationship'] ?? 'Relative') . ': ' . ($state['first_name'] ?? '') . ' ' . ($state['last_name'] ?? '')))
                                ->columns(2)
                                ->schema([
                                    Select::make('relationship')
                                        ->label('Relation')
                                        ->options([
                                            'Grandparent' => 'Grandparent',
                                            'Uncle' => 'Uncle',
                                            'Aunt' => 'Aunt',
                                            'Sibling' => 'Sibling',
                                            'Other' => 'Other',
                                        ])
                                        ->default('Grandparent'),
                                    Select::make('title')
                                        ->label('Title')
                                        ->options(['Mr.' => 'Mr.', 'Mrs.' => 'Mrs.', 'Ms.' => 'Ms.', 'Dr.' => 'Dr.']),
                                    TextInput::make('first_name')->label('First Name')->maxLength(80),
                                    TextInput::make('last_name')->label('Last Name')->maxLength(80),
                                    TextInput::make('email')->label('Email')->email()->maxLength(120),
                                    TextInput::make('cell_phone')->label('Cell Phone')->tel()->maxLength(30),
                                    TextInput::make('home_phone')->label('Home Phone')->tel()->maxLength(30),
                                    TextInput::make('street_address')->label('Street Address')->columnSpanFull(),
                                    TextInput::make('apartment_unit')->label('Apartment / Unit')->columnSpanFull(),
                                    TextInput::make('city')->label('City'),
                                    TextInput::make('state')->label('State'),
                                    TextInput::make('zip_code')->label('Zip Code'),
                                    TextInput::make('country')->label('Country')->default('India'),
                                ]),
                        ]),

                    Step::make('Emergency Contacts')
                        ->icon('heroicon-o-phone')
                        ->schema([
                            Repeater::make('emergency_contacts')
                                ->label('Emergency Contacts')
                                ->addActionLabel('Add Contact')
                                ->defaultItems(0)
                                ->itemLabel(fn (array $state): string => trim(($state['contact_type'] ?? 'Contact') . ': ' . ($state['first_name'] ?? '') . ' ' . ($state['last_name'] ?? '')))
                                ->columns(2)
                                ->schema([
                                    Select::make('contact_type')
                                        ->label('Contact Type')
                                        ->options([
                                            'Regular' => 'Regular',
                                            'Medical' => 'Medical',
                                            'Pickup Authorized' => 'Pickup Authorized',
                                        ])
                                        ->default('Regular'),
                                    TextInput::make('first_name')->label('First Name')->maxLength(80),
                                    TextInput::make('last_name')->label('Last Name')->maxLength(80),
                                    TextInput::make('email')->label('Email')->email()->maxLength(120),
                                    TextInput::make('cell_phone')->label('Cell Phone')->tel()->maxLength(30),
                                    TextInput::make('work_phone')->label('Work Phone')->tel()->maxLength(30),
                                    TextInput::make('home_phone')->label('Home Phone')->tel()->maxLength(30),
                                    TextInput::make('street_address')->label('Street Address')->columnSpanFull(),
                                    TextInput::make('apartment_unit')->label('Apartment / Unit')->columnSpanFull(),
                                    TextInput::make('city')->label('City'),
                                    TextInput::make('state')->label('State'),
                                    TextInput::make('zip_code')->label('Zip Code'),
                                    TextInput::make('country')->label('Country')->default('India'),
                                ]),
                        ]),

                    Step::make('Review / Statements')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Section::make('Family Settings')
                                ->columns(2)
                                ->schema([
                                    Toggle::make('paper_statement')->label('Paper Statement')->default(false),
                                    Toggle::make('auto_pay')->label('Auto Pay')->default(false),
                                ]),
                            Section::make('Statement settings for this family')
                                ->columns(2)
                                ->schema([
                                    Select::make('statement_send_to')
                                        ->label('Send statements to')
                                        ->options(['follow_school' => 'Follow the school', 'primary_parent' => 'Primary parent', 'both_parents' => 'Both parents'])
                                        ->default('follow_school'),
                                    Select::make('statement_deliver_by')
                                        ->label('Deliver by')
                                        ->options(['follow_school' => 'Follow the school', 'email' => 'Email', 'print' => 'Print'])
                                        ->default('follow_school'),
                                    Select::make('statement_language')
                                        ->label('Language')
                                        ->options(['follow_school' => 'Follow the school', 'english' => 'English'])
                                        ->default('follow_school'),
                                    Select::make('statement_email_target')
                                        ->label("Which contact's email gets statements")
                                        ->options(['main_email' => "The family's main email", 'secondary_email' => 'Secondary contact email'])
                                        ->default('main_email'),
                                    Textarea::make('statement_note')
                                        ->label('Statement note')
                                        ->placeholder('Prints on every statement for this family')
                                        ->rows(2)
                                        ->columnSpanFull(),
                                ]),
                            Section::make('Billing Address')
                                ->schema([
                                    Checkbox::make('billing_same_as_mailing')
                                        ->label('Billing address is the same as mailing address')
                                        ->default(true)
                                        ->live(),
                                    Textarea::make('billing_address')
                                        ->label('Billing Address')
                                        ->rows(2)
                                        ->visible(fn (Get $get): bool => ! (bool) $get('billing_same_as_mailing')),
                                ]),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
