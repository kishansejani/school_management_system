<?php

namespace App\Filament\Resources\Divisions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DivisionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('standard.name')->label('Standard')->searchable()->sortable()->toggleable(),
                TextColumn::make('name')->label('Division')->searchable()->sortable()->toggleable(),
                TextColumn::make('capacity')->sortable()->toggleable(),
                TextColumn::make('classTeacher.name')->label('Class Teacher')->searchable()->sortable()->toggleable(),
                TextColumn::make('is_active')->label('Status')->badge()->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')->color(fn (bool $state): string => $state ? 'success' : 'danger')->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('standard_id')->label('Standard')->relationship('standard', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
