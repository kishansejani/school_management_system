<?php

namespace App\Filament\Resources\Standards\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StandardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Standard Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Standard Name (e.g. Nursery, Std 1)')->required()->maxLength(60),
                        TextInput::make('code')->label('Code (e.g. NUR, STD1)')->required()->maxLength(32),
                        TextInput::make('sort_order')->numeric()->default(0)->required(),
                        Toggle::make('is_active')->default(true),
                    ]),
            ]);
    }
}
