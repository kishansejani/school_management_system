<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('code')
                            ->required()
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->tel()->maxLength(32),
                        Select::make('subscription_plan')
                            ->options([
                                'basic' => 'Basic',
                                'standard' => 'Standard',
                                'enterprise' => 'Enterprise',
                            ])
                            ->default('standard')
                            ->required(),
                        Textarea::make('address')->columnSpanFull(),
                        TextInput::make('city')->maxLength(100),
                        TextInput::make('state')->maxLength(100),
                        TextInput::make('country')->default('India')->maxLength(100),
                        TimePicker::make('opening_time')->default('08:00:00')->required(),
                        TextInput::make('late_grace_minutes')->numeric()->default(15)->required(),
                        Toggle::make('is_active')->default(true),
                    ]),
            ]);
    }
}
