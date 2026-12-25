<?php

namespace App\Filament\Resources\LeaveApplications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeaveApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.first_name')
                    ->label('Student')
                    ->formatStateUsing(fn ($record) => $record->student?->full_name ?? '-')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),
                TextColumn::make('teacher.user.name')
                    ->label('Teacher')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('applicant.name')
                    ->label('Applicant')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('leave_type')
                    ->label('Leave Type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('document_path')
                    ->label('Document')
                    ->formatStateUsing(fn ($state) => $state ? 'Uploaded' : '-')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
