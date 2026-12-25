<?php

namespace App\Filament\Resources\Homework\Schemas;

use App\Models\AcademicYear;
use App\Models\ClassAssignment;
use App\Models\Division;
use App\Models\Standard;
use App\Models\Subject;
use App\Models\Teacher;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class HomeworkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->options(fn () => AcademicYear::pluck('name', 'id')->toArray())
                            ->default(fn () => AcademicYear::where('is_current', true)->value('id') ?? AcademicYear::query()->value('id'))
                            ->required()
                            ->searchable(),

                        Select::make('standard_id')
                            ->label('Standard / Class')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set): void {
                                $set('division_id', null);
                                $set('subject_id', null);
                                $set('teacher_id', null);
                            }),

                        Select::make('division_id')
                            ->label('Division')
                            ->options(function (Get $get, $record): array {
                                $sid = $get('standard_id') ?? $record?->standard_id;
                                if (! $sid) {
                                    return [];
                                }

                                return Division::where('standard_id', $sid)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('standard_id') ?? $record?->standard_id))
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('teacher_id', null)),

                        Select::make('subject_id')
                            ->label('Subject')
                            ->options(function (Get $get, $record): array {
                                $sid = $get('standard_id') ?? $record?->standard_id;
                                if (! $sid) {
                                    return [];
                                }

                                $byStandard = Subject::where('standard_id', $sid)->orderBy('name')->pluck('name', 'id')->toArray();

                                return ! empty($byStandard)
                                    ? $byStandard
                                    : Subject::orderBy('name')->pluck('name', 'id')->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('standard_id') ?? $record?->standard_id))
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('teacher_id', null)),

                        Select::make('teacher_id')
                            ->label('Subject Teacher')
                            ->options(function (Get $get, $record): array {
                                $divisionId = $get('division_id') ?? $record?->division_id;
                                $subjectId = $get('subject_id') ?? $record?->subject_id;
                                if (! $divisionId) {
                                    return [];
                                }

                                $assignedIds = ClassAssignment::query()
                                    ->where('division_id', $divisionId)
                                    ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
                                    ->pluck('teacher_id')
                                    ->unique()
                                    ->toArray();

                                if (empty($assignedIds)) {
                                    $assignedIds = ClassAssignment::where('division_id', $divisionId)
                                        ->pluck('teacher_id')
                                        ->unique()
                                        ->toArray();
                                }

                                $query = Teacher::with('user:id,name');
                                if (! empty($assignedIds)) {
                                    $query->whereIn('id', $assignedIds);
                                }

                                return $query->get()
                                    ->mapWithKeys(fn (Teacher $t) => [$t->id => $t->user?->name ?? "Teacher #{$t->id}"])
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('division_id') ?? $record?->division_id))
                            ->searchable()
                            ->required(),

                        DatePicker::make('due_date')
                            ->label('Due Date')
                            ->default(now()->toDateString())
                            ->required(),

                        TextInput::make('title')
                            ->label('Homework Title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Homework Task / Instructions')
                            ->rows(4)
                            ->columnSpanFull(),

                        FileUpload::make('attachment_path')
                            ->label('Upload Image or PDF')
                            ->disk('public')
                            ->directory('homework-attachments')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
