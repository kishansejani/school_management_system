<x-filament-panels::page>
    <style>
        .sms-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .sms-stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(15, 30, 61, 0.04);
        }
        .sms-stat-num { font-size: 24px; font-weight: 700; color: #0F1E3D; }
        .sms-stat-lbl { font-size: 12px; color: #64748b; margin-top: 2px; }
        .sms-task-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 18px;
        }
        .sms-task-input {
            border: 1px solid #cbd5e1;
            border-radius: 9999px;
            padding: 7px 14px;
            font-size: 13px;
            background: #ffffff;
            color: #0f172a;
        }
        .sms-kanban-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .sms-kanban-col {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 14px;
            min-height: 320px;
        }
        .sms-kanban-item {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            box-shadow: 0 1px 4px rgba(15, 30, 61, 0.04);
        }
        @media (max-width: 900px) {
            .sms-stats-grid, .sms-kanban-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div>
        <div class="sms-stats-grid">
            <div class="sms-stat-card">
                <div class="sms-stat-num">{{ $stats['open'] }}</div>
                <div class="sms-stat-lbl">All open</div>
            </div>
            <div class="sms-stat-card">
                <div class="sms-stat-num">{{ $stats['mine'] }}</div>
                <div class="sms-stat-lbl">Mine</div>
            </div>
            <div class="sms-stat-card">
                <div class="sms-stat-num" style="color:#dc2626;">{{ $stats['overdue'] }}</div>
                <div class="sms-stat-lbl">Overdue</div>
            </div>
            <div class="sms-stat-card">
                <div class="sms-stat-num">{{ $stats['today'] }}</div>
                <div class="sms-stat-lbl">Today</div>
            </div>
            <div class="sms-stat-card">
                <div class="sms-stat-num">{{ $stats['next7'] }}</div>
                <div class="sms-stat-lbl">Next 7 days</div>
            </div>
        </div>

        <form wire:submit="createTask" class="sms-task-form">
            <input type="text" wire:model="newTitle" placeholder="Add a new task..." class="sms-task-input" style="flex:1;min-width:220px;" required />
            <select wire:model="newPriority" class="sms-task-input">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
            <input type="date" wire:model="newDueDate" class="sms-task-input" />
            <x-filament::button type="submit">+ New Task</x-filament::button>
        </form>

        <div class="sms-kanban-grid">
            @foreach ([
                ['title' => 'To do', 'items' => $todo, 'next' => 'in_progress', 'nextLabel' => 'Start'],
                ['title' => 'In progress', 'items' => $inProgress, 'next' => 'done', 'nextLabel' => 'Complete'],
                ['title' => 'Done', 'items' => $done, 'next' => 'todo', 'nextLabel' => 'Reopen'],
            ] as $col)
                <div class="sms-kanban-col">
                    <div style="display:flex;justify-content:space-between;align-items:center;font-weight:700;color:#0F1E3D;margin-bottom:12px;">
                        <span>{{ $col['title'] }}</span>
                        <span style="background:#e2e8f0;border-radius:9999px;padding:2px 8px;font-size:12px;">{{ $col['items']->count() }}</span>
                    </div>
                    @forelse ($col['items'] as $task)
                        <div class="sms-kanban-item">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                                <div style="font-weight:600;font-size:14px;color:#0F1E3D;">{{ $task->title }}</div>
                                <span style="font-size:11px;font-weight:700;padding:2px 6px;border-radius:6px;background:{{ $task->priority === 'high' ? '#fee2e2' : ($task->priority === 'medium' ? '#fef3c7' : '#f1f5f9') }};color:{{ $task->priority === 'high' ? '#b91c1c' : ($task->priority === 'medium' ? '#b45309' : '#475569') }};">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;font-size:12px;color:#64748b;">
                                <span>{{ $task->due_date?->format('d M Y') ?? 'No due date' }}</span>
                                <button type="button" wire:click="moveTask({{ $task->id }}, '{{ $col['next'] }}')" style="font-weight:700;color:#0F1E3D;cursor:pointer;">
                                    {{ $col['nextLabel'] }} →
                                </button>
                            </div>
                        </div>
                    @empty
                        <div style="text-align:center;padding:24px 0;font-size:12px;color:#94a3b8;">No tasks</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
