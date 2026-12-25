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
                            <button
                                type="button"
                                wire:click="openEditEvent({{ $e->id }})"
                                class="sms-cal-pill-event"
                                style="display:block;width:100%;text-align:left;border:none;cursor:pointer;"
                                title="Click to edit or delete: {{ $e->title }}"
                            >
                                {{ $e->title }}
                            </button>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>

    @if ($editModalOpen)
        <div style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,0.55);padding:16px;">
            <div style="background:#ffffff;border-radius:16px;padding:24px;width:100%;max-width:540px;box-shadow:0 20px 50px rgba(15,30,61,0.25);">
                <h3 style="font-size:18px;font-weight:700;color:#0F1E3D;margin:0 0 16px 0;">
                    Edit / Delete Event
                </h3>

                <form wire:submit="updateEvent">
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-bottom:14px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;">Event Title</label>
                            <input type="text" wire:model="editTitle" required style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:13px;color:#0f172a;" />
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;">Event Type</label>
                            <select wire:model="editEventType" style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:13px;color:#0f172a;">
                                <option value="event">Event</option>
                                <option value="exam">Exam</option>
                                <option value="ptm">PTM</option>
                                <option value="sports">Sports</option>
                                <option value="annual_function">Annual Function</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;">Start Date</label>
                            <input type="date" wire:model="editStartDate" required style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:13px;color:#0f172a;" />
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;">End Date</label>
                            <input type="date" wire:model="editEndDate" required style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:13px;color:#0f172a;" />
                        </div>
                    </div>

                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;">Description</label>
                        <textarea wire:model="editDescription" rows="3" style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:13px;color:#0f172a;"></textarea>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                        <x-filament::button color="danger" type="button" wire:click="deleteEvent">
                            Delete Event
                        </x-filament::button>
                        <div style="display:flex;gap:10px;">
                            <x-filament::button color="gray" type="button" wire:click="closeEditModal">
                                Cancel
                            </x-filament::button>
                            <x-filament::button type="submit">
                                Update Event
                            </x-filament::button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-filament-panels::page>
