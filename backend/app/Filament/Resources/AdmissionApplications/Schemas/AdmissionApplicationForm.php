<?php

namespace App\Filament\Resources\AdmissionApplications\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AdmissionApplicationForm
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
                TextInput::make('application_number')
                    ->required(),
                TextInput::make('student_data')
                    ->required(),
                TextInput::make('parent_data')
                    ->required(),
                Select::make('status')
                    ->options([
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'under_review' => 'Under review',
            'documents_required' => 'Documents required',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'admitted' => 'Admitted',
        ])
                    ->default('submitted')
                    ->required(),
                Textarea::make('remarks')
                    ->columnSpanFull(),
                TextInput::make('admitted_student_id')
                    ->numeric(),
            ]);
    }
}
