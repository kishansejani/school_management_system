<x-filament-panels::page>
    <style>
        .att-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: flex-end;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(15, 30, 61, 0.04);
        }
        .att-field {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 170px;
        }
        .att-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
        }
        .att-input {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 13px;
            background: #ffffff;
            color: #0f172a;
        }
        .att-table-wrap {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(15, 30, 61, 0.04);
        }
        .att-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .att-table th {
            background: #f8fafc;
            color: #0F1E3D;
            font-weight: 700;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .att-table td {
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }
        .att-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }
        .att-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .att-btn:hover {
            border-color: #0F1E3D;
        }
        .att-btn-active-present { background: #16a34a; color: #ffffff; border-color: #16a34a; }
        .att-btn-active-absent { background: #dc2626; color: #ffffff; border-color: #dc2626; }
        .att-btn-active-late { background: #d97706; color: #ffffff; border-color: #d97706; }
        .att-btn-active-half_day { background: #2563eb; color: #ffffff; border-color: #2563eb; }
        .att-btn-active-on_leave { background: #7c3aed; color: #ffffff; border-color: #7c3aed; }
    </style>

    <div class="att-filter-bar">
        <div class="att-field">
            <label class="att-label">Date</label>
            <input type="date" wire:model.live="attendanceDate" class="att-input" />
        </div>

        <div class="att-field">
            <label class="att-label">Standard / Class</label>
            <select wire:model.live="selectedStandardId" class="att-input">
                <option value="">All Standards</option>
                @foreach ($standards as $std)
                    <option value="{{ $std->id }}">{{ $std->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="att-field">
            <label class="att-label">Division</label>
            <select wire:model.live="selectedDivisionId" class="att-input">
                <option value="">All Divisions</option>
                @foreach ($divisions as $div)
                    <option value="{{ $div->id }}">{{ $div->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="att-field" style="flex: 1; min-width: 220px;">
            <label class="att-label">Search Student</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Name, Admission No, Roll No..." class="att-input" />
        </div>

        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <x-filament::button color="success" size="sm" wire:click="markFilteredAttendance('present')">
                Mark Filtered Present
            </x-filament::button>
            <x-filament::button color="danger" size="sm" wire:click="markFilteredAttendance('absent')">
                Mark Filtered Absent
            </x-filament::button>
        </div>
    </div>

    <div class="att-table-wrap">
        <table class="att-table">
            <thead>
                <tr>
                    <th>Roll</th>
                    <th>Adm No</th>
                    <th>Student Name</th>
                    <th>Standard</th>
                    <th>Division</th>
                    <th>Status ({{ $date }})</th>
                    <th style="text-align: right;">Mark Attendance</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    @php
                        $currentStatus = $attendanceMap[$student->id] ?? null;
                        $currentRemark = $remarksMap[$student->id] ?? null;
                        $badgeStyle = match($currentStatus) {
                            'present' => 'background:#dcfce7;color:#15803d;',
                            'absent' => 'background:#fee2e2;color:#b91c1c;',
                            'late' => 'background:#fef3c7;color:#b45309;',
                            'half_day' => 'background:#dbeafe;color:#1d4ed8;',
                            'on_leave' => 'background:#ede9fe;color:#6d28d9;',
                            default => 'background:#f1f5f9;color:#64748b;',
                        };
                    @endphp
                    <tr wire:key="att-student-{{ $student->id }}">
                        <td>{{ $student->roll_number ?? '-' }}</td>
                        <td>{{ $student->admission_number }}</td>
                        <td style="font-weight: 600; color: #0F1E3D;">{{ $student->full_name }}</td>
                        <td>{{ $student->standard?->name ?? '-' }}</td>
                        <td>{{ $student->division?->name ?? '-' }}</td>
                        <td>
                            <span class="att-badge" style="{{ $badgeStyle }}">
                                {{ $currentStatus ? str_replace('_', ' ', $currentStatus) : 'Not Marked' }}
                            </span>
                            @if ($currentRemark)
                                <div style="font-size: 11px; color: #475569; margin-top: 4px; max-width: 200px;">
                                    Reason: {{ $currentRemark }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 6px;">
                                @foreach ([
                                    'present' => 'Present',
                                    'absent' => 'Absent',
                                ] as $key => $lbl)
                                    <button
                                        type="button"
                                        wire:click="markAttendance({{ $student->id }}, '{{ $key }}')"
                                        class="att-btn {{ $currentStatus === $key ? 'att-btn-active-' . $key : '' }}"
                                    >
                                        {{ $lbl }}
                                    </button>
                                @endforeach
                                @foreach ([
                                    'late' => 'Late',
                                    'half_day' => 'Half Day',
                                    'on_leave' => 'Leave',
                                ] as $key => $lbl)
                                    <button
                                        type="button"
                                        wire:click="openReasonModal({{ $student->id }}, '{{ $key }}')"
                                        class="att-btn {{ $currentStatus === $key ? 'att-btn-active-' . $key : '' }}"
                                    >
                                        {{ $lbl }}
                                    </button>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 28px; color: #64748b;">
                            No students found for the selected filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reasonModalOpen)
        <div style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,0.55);padding:16px;">
            <div style="background:#ffffff;border-radius:16px;padding:24px;width:100%;max-width:440px;box-shadow:0 20px 50px rgba(15,30,61,0.25);">
                <h3 style="font-size:17px;font-weight:700;color:#0F1E3D;margin:0 0 6px 0;">
                    {{ ucfirst(str_replace('_', ' ', $reasonStatus)) }} Reason
                </h3>
                <p style="font-size:13px;color:#64748b;margin:0 0 14px 0;">
                    Student: <strong style="color:#0F1E3D;">{{ $reasonStudentName }}</strong> ({{ $date }})
                </p>

                <form wire:submit="saveReasonAttendance">
                    <textarea
                        wire:model="reasonText"
                        rows="3"
                        placeholder="Enter reason (e.g. Bus late, Medical half day, Family leave)..."
                        style="width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:10px 12px;font-size:13px;color:#0f172a;margin-bottom:16px;"
                        required
                    ></textarea>

                    <div style="display:flex;justify-content:flex-end;gap:10px;">
                        <x-filament::button color="gray" type="button" wire:click="closeReasonModal">
                            Cancel
                        </x-filament::button>
                        <x-filament::button type="submit">
                            Save Attendance
                        </x-filament::button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-filament-panels::page>
