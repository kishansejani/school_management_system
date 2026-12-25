<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Models\Division;
use App\Models\Standard;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Teacher Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Teacher Name')
                            ->placeholder('e.g. Priya Sharma')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(120),
                        TextInput::make('phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(30),
                        TextInput::make('password')
                            ->label('Login Password')
                            ->password()
                            ->revealable()
                            ->placeholder('Default: admin@123 if left blank')
                            ->minLength(6),
                        TextInput::make('employee_id')
                            ->label('Employee ID')
                            ->placeholder('e.g. TCH-2026-001')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('qualification')
                            ->label('Qualification')
                            ->placeholder('e.g. M.Sc., B.Ed.'),
                        TextInput::make('specialization')
                            ->label('Specialization')
                            ->placeholder('e.g. Mathematics'),
                        DatePicker::make('joining_date')
                            ->label('Joining Date'),
                        TextInput::make('salary_base')
                            ->label('Salary Base')
                            ->required()
                            ->numeric()
                            ->default(0.0),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false)
                            ->required(),
                    ])->columnSpanFull(),

                Section::make('Class & Division Assignment')
                    ->columns(2)
                    ->schema([
                        Select::make('standard_id')
                            ->label('Class / Standard')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                            ->searchable()
                            ->live(),
                        Select::make('division_ids')
                            ->label('Division(s)')
                            ->multiple()
                            ->options(fn (Get $get) => Division::query()
                                ->when($get('standard_id'), fn ($q, $sid) => $q->where('standard_id', $sid))
                                ->pluck('name', 'id')
                                ->toArray())
                            ->searchable(),
                    ])->columnSpanFull(),
            ]);
    }
}
