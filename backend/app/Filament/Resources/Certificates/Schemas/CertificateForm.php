<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                Select::make('template_id')
                    ->label('Template')
                    ->options(fn () => \App\Models\CertificateTemplate::pluck('name', 'id')->toArray())
                    ->searchable(),
                Select::make('type')
                    ->options([
            'bonafide' => 'Bonafide',
            'leaving' => 'Leaving',
            'transfer' => 'Transfer',
            'character' => 'Character',
            'study' => 'Study',
            'id_card' => 'Id card',
        ])
                    ->required(),
                TextInput::make('certificate_number')
                    ->required(),
                TextInput::make('verification_code')
                    ->required(),
                DatePicker::make('issue_date')
                    ->required(),
                Select::make('status')
                    ->options(['issued' => 'Issued', 'cancelled' => 'Cancelled'])
                    ->default('issued')
                    ->required(),
                TextInput::make('issued_by')
                    ->numeric(),
            ]);
    }
}
