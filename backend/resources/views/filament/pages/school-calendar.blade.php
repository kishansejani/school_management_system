<x-filament-panels::page>
    <div class="space-y-4">
        {{-- Controls --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-center gap-2">
                <x-filament::button color="gray" size="sm" wire:click="prevMonth">← Prev</x-filament::button>
                <x-filament::button color="gray" size="sm" wire:click="goToday">Today</x-filament::button>
                <x-filament::button color="gray" size="sm" wire:click="nextMonth">Next →</x-filament::button>
                <span class="ml-3 text-lg font-bold">{{ $monthLabel }}</span>
            </div>

            <form wire:submit="addEvent" class="flex flex-wrap items-center gap-2">
                <input type="text" wire:model="eventTitle" placeholder="Event title..." class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm dark:border-gray-700 dark:bg-gray-800" required />
                <select wire:model="eventType" class="rounded-lg border border-gray-300 px-2 py-1.5 text-sm dark:border-gray-700 dark:bg-gray-800">
                    <option value="event">Event</option>
                    <option value="exam">Exam</option>
                    <option value="ptm">PTM</option>
                    <option value="sports">Sports</option>
                    <option value="annual_function">Annual Function</option>
                </select>
                <input type="date" wire:model="eventDate" class="rounded-lg border border-gray-300 px-2 py-1.5 text-sm dark:border-gray-700 dark:bg-gray-800" required />
                <x-filament::button type="submit" size="sm">+ Add Event</x-filament::button>
            </form>
        </div>

        {{-- Monthly Grid --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <div class="grid grid-cols-7 border-b border-gray-200 bg-gray-50 text-center text-xs font-semibold uppercase text-gray-500 dark:border-gray-700 dark:bg-gray-800">
                <div class="py-2">Sun</div>
                <div class="py-2">Mon</div>
                <div class="py-2">Tue</div>
                <div class="py-2">Wed</div>
                <div class="py-2">Thu</div>
                <div class="py-2">Fri</div>
                <div class="py-2">Sat</div>
            </div>

            <div class="grid grid-cols-7">
                @for ($i = 0; $i < $startPadding; $i++)
                    <div class="min-h-[100px] border-b border-r border-gray-100 bg-gray-50/40 p-2 dark:border-gray-800"></div>
                @endfor

                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $dayHolidays = $holidays->filter(fn ($h) => $h->start_date->toDateString() <= $dateStr && $h->end_date->toDateString() >= $dateStr);
                        $dayEvents = $events->filter(fn ($e) => $e->start_datetime->toDateString() <= $dateStr && $e->end_datetime->toDateString() >= $dateStr);
                    @endphp
                    <div class="min-h-[100px] border-b border-r border-gray-100 p-2 dark:border-gray-800">
                        <div class="mb-1 text-xs font-semibold {{ $dateStr === now()->toDateString() ? 'inline-block rounded-full bg-indigo-600 px-2 py-0.5 text-white' : 'text-gray-700 dark:text-gray-300' }}">
                            {{ $day }}
                        </div>
                        <div class="space-y-1">
                            @foreach ($dayHolidays as $h)
                                <div class="truncate rounded bg-amber-600 px-1.5 py-0.5 text-[11px] font-medium text-white">
                                    {{ $h->title }}
                                </div>
                            @endforeach
                            @foreach ($dayEvents as $e)
                                <div class="truncate rounded bg-blue-600 px-1.5 py-0.5 text-[11px] font-medium text-white">
                                    {{ $e->title }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</x-filament-panels::page>
