<?php

namespace App\Filament\Resources\LibraryBooks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LibraryBookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('school_id')
                    ->relationship('school', 'name')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('author'),
                TextInput::make('isbn'),
                TextInput::make('category'),
                TextInput::make('total_copies')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('available_copies')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
