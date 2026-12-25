<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Summary Cards --}}
        <div class="grid grid-cols-2 gap-4 md:grid-cols-5">
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="text-2xl font-bold">{{ $stats['open'] }}</div>
                <div class="text-xs text-gray-500">All open</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="text-2xl font-bold">{{ $stats['mine'] }}</div>
                <div class="text-xs text-gray-500">Mine</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="text-2xl font-bold text-red-600">{{ $stats['overdue'] }}</div>
                <div class="text-xs text-gray-500">Overdue</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="text-2xl font-bold">{{ $stats['today'] }}</div>
                <div class="text-xs text-gray-500">Today</div>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="text-2xl font-bold">{{ $stats['next7'] }}</div>
                <div class="text-xs text-gray-500">Next 7 days</div>
            </div>
        </div>

        {{-- Quick Add Task --}}
        <form wire:submit="createTask" class="flex flex-wrap items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <input type="text" wire:model="newTitle" placeholder="Add a new task..." class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800" required />
            <select wire:model="newPriority" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
            <input type="date" wire:model="newDueDate" class="rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800" />
            <x-filament::button type="submit">+ New Task</x-filament::button>
        </form>

        {{-- Kanban Columns --}}
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ([
                ['title' => 'To do', 'items' => $todo, 'next' => 'in_progress', 'nextLabel' => 'Start'],
                ['title' => 'In progress', 'items' => $inProgress, 'next' => 'done', 'nextLabel' => 'Complete'],
                ['title' => 'Done', 'items' => $done, 'next' => 'todo', 'nextLabel' => 'Reopen'],
            ] as $col)
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
                    <div class="mb-3 flex items-center justify-between font-semibold">
                        <span>{{ $col['title'] }}</span>
                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs dark:bg-gray-700">{{ $col['items']->count() }}</span>
                    </div>
                    <div class="space-y-3">
                        @forelse ($col['items'] as $task)
                            <div class="rounded-lg border border-gray-200 bg-white p-3 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-medium text-sm">{{ $task->title }}</div>
                                    <span class="rounded px-1.5 py-0.5 text-[11px] font-semibold {{ $task->priority === 'high' ? 'bg-red-100 text-red-700' : ($task->priority === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                                <div class="mt-2 flex items-center justify-between text-xs text-gray-500">
                                    <span>{{ $task->due_date?->format('d M Y') ?? 'No due date' }}</span>
                                    <button type="button" wire:click="moveTask({{ $task->id }}, '{{ $col['next'] }}')" class="font-semibold text-indigo-600 hover:underline">
                                        {{ $col['nextLabel'] }} →
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="py-6 text-center text-xs text-gray-400">No tasks</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
