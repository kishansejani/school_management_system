<x-filament-panels::page>
    <style>
        .sms-cal-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 14px 18px;
            box-shadow: 0 2px 10px rgba(15, 30, 61, 0.04);
            margin-bottom: 16px;
        }
        .sms-cal-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 30, 61, 0.04);
        }
        .sms-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
        }
        .sms-cal-head {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            padding: 10px 4px;
        }
        .sms-cal-cell {
            min-height: 110px;
            border-right: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            padding: 8px;
            background: #ffffff;
        }
        .sms-cal-cell-pad {
            background: #f8fafc;
        }
        .sms-cal-day {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
            display: inline-block;
        }
        .sms-cal-today {
            background: #0F1E3D;
            color: #ffffff;
            border-radius: 9999px;
            padding: 2px 8px;
        }
        .sms-cal-pill-holiday {
            background: #C9A25A;
            color: #ffffff;
            border-radius: 6px;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sms-cal-pill-event {
            background: #0F1E3D;
            color: #ffffff;
            border-radius: 6px;
            padding: 2px 6px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sms-cal-input {
            border: 1px solid #cbd5e1;
            border-radius: 9999px;
            padding: 6px 12px;
            font-size: 13px;
            background: #ffffff;
            color: #0f172a;
        }
    </style>

    <div>
        <div class="sms-cal-bar">
            <div style="display:flex;align-items:center;gap:8px;">
                <x-filament::button color="gray" size="sm" wire:click="prevMonth">← Prev</x-filament::button>
                <x-filament::button color="gray" size="sm" wire:click="goToday">Today</x-filament::button>
                <x-filament::button color="gray" size="sm" wire:click="nextMonth">Next →</x-filament::button>
                <span style="margin-left:10px;font-size:18px;font-weight:700;color:#0F1E3D;">{{ $monthLabel }}</span>
            </div>

            <form wire:submit="addEvent" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                <input type="text" wire:model="eventTitle" placeholder="Event title..." class="sms-cal-input" required />
                <select wire:model="eventType" class="sms-cal-input">
                    <option value="event">Event</option>
                    <option value="exam">Exam</option>
                    <option value="ptm">PTM</option>
                    <option value="sports">Sports</option>
                    <option value="annual_function">Annual Function</option>
                </select>
                <input type="date" wire:model="eventDate" class="sms-cal-input" required />
                <x-filament::button type="submit" size="sm">+ Add Event</x-filament::button>
            </form>
        </div>

        <div class="sms-cal-card">
            <div class="sms-cal-grid">
                @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                    <div class="sms-cal-head">{{ $dayName }}</div>
                @endforeach

                @for ($i = 0; $i < $startPadding; $i++)
                    <div class="sms-cal-cell sms-cal-cell-pad"></div>
                @endfor

                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        $dayHolidays = $holidays->filter(fn ($h) => $h->start_date->toDateString() <= $dateStr && $h->end_date->toDateString() >= $dateStr);
                        $dayEvents = $events->filter(fn ($e) => $e->start_datetime->toDateString() <= $dateStr && $e->end_datetime->toDateString() >= $dateStr);
                    @endphp
                    <div class="sms-cal-cell">
                        <span class="sms-cal-day {{ $dateStr === now()->toDateString() ? 'sms-cal-today' : '' }}">
                            {{ $day }}
                        </span>
                        @foreach ($dayHolidays as $h)
                            <div class="sms-cal-pill-holiday" title="{{ $h->title }}">{{ $h->title }}</div>
                        @endforeach
                        @foreach ($dayEvents as $e)
                            <div class="sms-cal-pill-event" title="{{ $e->title }}">{{ $e->title }}</div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</x-filament-panels::page>
