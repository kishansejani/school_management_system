<?php

namespace App\Filament\Resources\Homework\Tables;

use App\Models\Homework;
use App\Models\Student;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HomeworkTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('standard.name')
                    ->label('Standard')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('division.name')
                    ->label('Division')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('subject.name')
                    ->label('Subject')
                    ->searchable(),
                TextColumn::make('teacher.user.name')
                    ->label('Teacher')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('title')
                    ->label('Homework')
                    ->searchable(),
                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('attachment_path')
                    ->label('File')
                    ->formatStateUsing(fn ($state) => $state ? 'Image / PDF' : '-')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('submissions_count')
                    ->label('Submitted / Pending')
                    ->state(function (Homework $record): string {
                        $total = Student::where('standard_id', $record->standard_id)
                            ->where('division_id', $record->division_id)
                            ->count();
                        $submitted = $record->submissions()->count();
                        $pending = max(0, $total - $submitted);

                        return "{$submitted} Submitted / {$pending} Pending";
                    })
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                SelectFilter::make('standard_id')
                    ->label('Standard')
                    ->relationship('standard', 'name'),
                SelectFilter::make('division_id')
                    ->label('Division')
                    ->relationship('division', 'name'),
                SelectFilter::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name'),
            ])
            ->recordActions([
                Action::make('submissions')
                    ->label('Submissions')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('info')
                    ->modalHeading(fn (Homework $record) => "Submissions — {$record->title} ({$record->standard?->name} - {$record->division?->name})")
                    ->modalWidth('3xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(function (Homework $record) {
                        $students = Student::query()
                            ->where('standard_id', $record->standard_id)
                            ->where('division_id', $record->division_id)
                            ->orderBy('roll_number')
                            ->get();
                        $submissions = $record->submissions()->get()->keyBy('student_id');

                        return view('filament.resources.homework.submissions-modal', [
                            'homework' => $record,
                            'students' => $students,
                            'submissions' => $submissions,
                        ]);
                    }),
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
