<?php

namespace App\Filament\Resources\Vehicles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VehicleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                TextInput::make('vehicle_number')
                    ->required(),
                TextInput::make('driver_name')
                    ->required(),
                TextInput::make('driver_phone')
                    ->tel(),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->default(40),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
