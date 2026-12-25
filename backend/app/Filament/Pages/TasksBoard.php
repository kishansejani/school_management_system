<?php

namespace App\Filament\Pages;

use App\Models\Task;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class TasksBoard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Attendance & Tasks';

    protected static ?string $navigationLabel = 'Tasks & Notes';

    protected static ?string $title = 'Tasks & Notes';

    protected string $view = 'filament.pages.tasks-board';

    public string $newTitle = '';

    public string $newPriority = 'medium';

    public ?string $newDueDate = null;

    public ?int $newAssignedTo = null;

    public function createTask(): void
    {
        if (trim($this->newTitle) === '') {
            return;
        }

        $user = Auth::user();
        Task::create([
            'school_id' => $user->school_id ?? 1,
            'created_by' => $user->id,
            'assigned_to' => $this->newAssignedTo ?: $user->id,
            'title' => trim($this->newTitle),
            'status' => 'todo',
            'priority' => $this->newPriority,
            'due_date' => $this->newDueDate ?: null,
        ]);

        $this->newTitle = '';
        $this->newDueDate = null;

        Notification::make()->title('Task Created')->success()->send();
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
            'users' => User::when(Auth::user()?->school_id, fn ($q, $sid) => $q->where('school_id', $sid))->pluck('name', 'id'),
        ];
    }
}
