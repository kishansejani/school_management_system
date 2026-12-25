<?php

namespace App\Filament\Resources\LeaveApplications\Schemas;

use App\Models\ClassAssignment;
use App\Models\Division;
use App\Models\Standard;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class LeaveApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->schema([
                        Select::make('standard_filter')
                            ->label('Standard / Class')
                            ->options(fn () => Standard::orderBy('sort_order')->pluck('name', 'id')->toArray())
                            ->dehydrated(false)
                            ->live()
                            ->afterStateHydrated(function (Select $component, $record): void {
                                if ($record?->student?->standard_id) {
                                    $component->state($record->student->standard_id);
                                }
                            })
                            ->afterStateUpdated(function (Set $set): void {
                                $set('division_filter', null);
                                $set('student_id', null);
                                $set('teacher_id', null);
                            }),

                        Select::make('division_filter')
                            ->label('Division')
                            ->options(function (Get $get, $record): array {
                                $standardId = $get('standard_filter') ?? $record?->student?->standard_id;
                                if (! $standardId) {
                                    return [];
                                }

                                return Division::query()
                                    ->where('standard_id', $standardId)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('standard_filter') ?? $record?->student?->standard_id))
                            ->dehydrated(false)
                            ->live()
                            ->afterStateHydrated(function (Select $component, $record): void {
                                if ($record?->student?->division_id) {
                                    $component->state($record->student->division_id);
                                }
                            })
                            ->afterStateUpdated(function (Set $set): void {
                                $set('student_id', null);
                                $set('teacher_id', null);
                            }),

                        Select::make('student_id')
                            ->label('Student')
                            ->options(function (Get $get, $record): array {
                                $divisionId = $get('division_filter') ?? $record?->student?->division_id;
                                if (! $divisionId) {
                                    return [];
                                }

                                return Student::query()
                                    ->where('division_id', $divisionId)
                                    ->orderBy('first_name')
                                    ->get()
                                    ->mapWithKeys(fn (Student $s) => [$s->id => "{$s->full_name} ({$s->admission_number})"])
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('division_filter') ?? $record?->student?->division_id))
                            ->searchable()
                            ->required(),

                        Select::make('teacher_id')
                            ->label('Class Teacher')
                            ->options(function (Get $get, $record): array {
                                $divisionId = $get('division_filter') ?? $record?->student?->division_id;
                                if (! $divisionId) {
                                    return [];
                                }

                                $assignedIds = ClassAssignment::where('division_id', $divisionId)
                                    ->pluck('teacher_id')
                                    ->unique()
                                    ->toArray();

                                $query = Teacher::with('user:id,name');
                                if (! empty($assignedIds)) {
                                    $query->whereIn('id', $assignedIds);
                                }

                                return $query->get()
                                    ->mapWithKeys(fn (Teacher $t) => [$t->id => $t->user?->name ?? "Teacher #{$t->id}"])
                                    ->toArray();
                            })
                            ->disabled(fn (Get $get, $record): bool => blank($get('division_filter') ?? $record?->student?->division_id))
                            ->searchable(),

                        Select::make('applicant_user_id')
                            ->label('Applicant')
                            ->options(fn () => User::pluck('name', 'id')->toArray())
                            ->default(fn () => Auth::id())
                            ->required()
                            ->searchable(),

                        Select::make('leave_type')
                            ->label('Leave Type')
                            ->options([
                                'sick' => 'Sick Leave',
                                'casual' => 'Casual Leave',
                                'family' => 'Family Function',
                                'other' => 'Other',
                            ])
                            ->default('sick')
                            ->required(),

                        DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required(),

                        DatePicker::make('end_date')
                            ->label('End Date')
                            ->required(),

                        FileUpload::make('document_path')
                            ->label('Supporting Document')
                            ->disk('public')
                            ->directory('leave-documents')
                            ->downloadable()
                            ->openable(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->required(),

                        Textarea::make('reason')
                            ->label('Reason')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('parent_remarks')
                            ->label('Parent Remarks')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
