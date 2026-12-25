<?php

namespace App\Filament\Resources\Subjects\Schemas;

use App\Models\Standard;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subject Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required()->maxLength(100),
                        TextInput::make('code')->required()->maxLength(32),
                        Select::make('standard_id')
                            ->label('Standard (optional)')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id'))
                            ->searchable()
                            ->nullable(),
                        Select::make('type')
                            ->options([
                                'theory' => 'Theory',
                                'practical' => 'Practical',
                                'both' => 'Theory & Practical',
                            ])
                            ->default('theory')
                            ->required(),
                        Toggle::make('is_active')->default(true),
                    ]),
            ]);
    }
}
