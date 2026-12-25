<?php

namespace App\Filament\Resources\Divisions\Schemas;

use App\Enums\UserRole;
use App\Models\Standard;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Division Details')
                    ->columns(2)
                    ->schema([
                        Select::make('standard_id')
                            ->label('Standard')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        TextInput::make('name')->label('Division (e.g. A, B, C)')->required()->maxLength(32),
                        TextInput::make('capacity')->numeric()->default(40)->required(),
                        Select::make('class_teacher_id')
                            ->label('Class Teacher')
                            ->options(fn () => User::whereHas('role', fn ($q) => $q->where('name', UserRole::Teacher->value))
                                ->when(auth()->user()?->school_id, fn ($q, $sid) => $q->where('school_id', $sid))
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->nullable(),
                        Toggle::make('is_active')->default(true),
                    ]),
            ]);
    }
}
