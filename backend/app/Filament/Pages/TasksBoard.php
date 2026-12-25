<?php

namespace App\Filament\Pages;

use App\Models\Task;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Illuminate\Support\Facades\Auth;

class TasksBoard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Attendance & Tasks';

    protected static ?string $navigationLabel = 'Tasks & Notes';

    protected static ?string $title = 'Tasks & Notes';

    protected string $view = 'filament.pages.tasks-board';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('new_task')
                ->label('New Task')
                ->icon('heroicon-o-plus')
                ->modalHeading('Create New Task')
                ->modalSubmitActionLabel('Create Task')
                ->modalWidth('2xl')
                ->form([
                    Grid::make(2)
                        ->schema([
                            TextInput::make('title')
                                ->label('Task Title')
                                ->required()
                                ->maxLength(255),
                            Select::make('priority')
                                ->label('Priority')
                                ->options([
                                    'low' => 'Low',
                                    'medium' => 'Medium',
                                    'high' => 'High',
                                ])
                                ->default('medium')
                                ->required(),
                            DatePicker::make('due_date')
                                ->label('Due Date'),
                            Select::make('assigned_to')
                                ->label('Assign To')
                                ->options(fn () => User::when(Auth::user()?->school_id, fn ($q, $sid) => $q->where('school_id', $sid))->pluck('name', 'id')->toArray())
                                ->default(fn () => Auth::id())
                                ->searchable(),
                            Textarea::make('description')
                                ->label('Description')
                                ->rows(3)
                                ->columnSpanFull(),
                        ]),
                ])
                ->action(function (array $data): void {
                    $user = Auth::user();
                    Task::create([
                        'school_id' => $user->school_id ?? 1,
                        'created_by' => $user->id,
                        'assigned_to' => $data['assigned_to'] ?? $user->id,
                        'title' => trim($data['title']),
                        'description' => $data['description'] ?? null,
                        'status' => 'todo',
                        'priority' => $data['priority'] ?? 'medium',
                        'due_date' => $data['due_date'] ?? null,
                    ]);

                    Notification::make()->title('Task Created')->success()->send();
                }),
        ];
    }

    public function moveTask(int $taskId, string $status): void
    {
        if (! in_array($status, ['todo', 'in_progress', 'done'], true)) {
            return;
        }

        Task::where('id', $taskId)->update(['status' => $status]);
        Notification::make()->title('Task Updated')->success()->send();
    }

    public function getViewData(): array
    {
        $today = now()->toDateString();
        $next7 = now()->addDays(7)->toDateString();
        $userId = Auth::id();

        $all = Task::with('assignee:id,name')->orderBy('due_date')->get();

        return [
            'stats' => [
                'open' => $all->where('status', '!=', 'done')->count(),
                'mine' => $all->where('status', '!=', 'done')->where('assigned_to', $userId)->count(),
                'overdue' => $all->where('status', '!=', 'done')->filter(fn ($t) => $t->due_date && $t->due_date->toDateString() < $today)->count(),
                'today' => $all->where('status', '!=', 'done')->filter(fn ($t) => $t->due_date && $t->due_date->toDateString() === $today)->count(),
                'next7' => $all->where('status', '!=', 'done')->filter(fn ($t) => $t->due_date && $t->due_date->toDateString() >= $today && $t->due_date->toDateString() <= $next7)->count(),
            ],
            'todo' => $all->where('status', 'todo'),
            'inProgress' => $all->where('status', 'in_progress'),
            'done' => $all->where('status', 'done'),
        ];
    }
}
