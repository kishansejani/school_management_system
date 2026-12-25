<?php

namespace App\Filament\Resources\LeaveApplications\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LeaveApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id'),
                Select::make('teacher_id')
                    ->relationship('teacher', 'id'),
                Select::make('applicant_user_id')
                    ->label('Applicant')
                    ->options(fn () => \App\Models\User::pluck('name', 'id')->toArray())
                    ->required()
                    ->searchable(),
                TextInput::make('leave_type')
                    ->required()
                    ->default('sick'),
                DatePicker::make('start_date')
                    ->required(),
                DatePicker::make('end_date')
                    ->required(),
                Textarea::make('reason')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('document_path'),
                Textarea::make('parent_remarks')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
        ])
                    ->default('pending')
                    ->required(),
                Toggle::make('escalated_to_principal')
                    ->required(),
            ]);
    }
}
