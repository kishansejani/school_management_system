<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role & Permissions')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required()->maxLength(50)->unique(ignoreRecord: true),
                        TextInput::make('display_name')->required()->maxLength(100),
                        TextInput::make('description')->maxLength(255)->columnSpanFull(),
                        CheckboxList::make('permissions')
                            ->relationship('permissions', 'display_name')
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
