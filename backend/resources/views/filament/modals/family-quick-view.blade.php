<div style="display:flex;flex-direction:column;gap:16px;font-size:13.5px;color:#1E293B;">
    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;background:#F8FAFC;border:1px solid #E5E7EB;border-radius:14px;padding:14px 16px;">
        <div>
            <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Email</div>
            <div style="font-weight:500;color:#0F1E3D;">{{ $family->user?->email ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Phone</div>
            <div style="font-weight:500;color:#0F1E3D;">{{ $family->user?->phone ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Occupation</div>
            <div style="font-weight:500;color:#0F1E3D;">{{ $family->occupation ?? '—' }}</div>
        </div>
        <div>
            <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Emergency Contact</div>
            <div style="font-weight:500;color:#0F1E3D;">{{ $family->emergency_contact ?? '—' }}</div>
        </div>
        <div style="grid-column:1 / -1;">
            <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;">Address</div>
            <div style="font-weight:500;color:#0F1E3D;">{{ $family->address ?? '—' }}</div>
        </div>
    </div>

    <div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
            <span style="font-size:13px;font-weight:700;color:#0F1E3D;">Children</span>
            <span style="background:#0F1E3D;color:#FFFFFF;font-size:11px;font-weight:600;padding:2px 9px;border-radius:9999px;">{{ $family->students->count() }}</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            @forelse ($family->students as $student)
                <div style="display:flex;align-items:center;justify-content:space-between;background:#FFFFFF;border:1px solid #E5E7EB;border-radius:12px;padding:10px 14px;">
                    <span style="font-weight:600;color:#0F1E3D;">{{ $student->full_name }}</span>
                    <span style="font-size:12px;font-weight:500;color:#475569;background:#F1F5F9;padding:3px 10px;border-radius:9999px;">
                        {{ $student->standard?->name }} - {{ $student->division?->name }} ({{ $student->admission_number }})
                    </span>
                </div>
            @empty
                <div style="font-size:12.5px;color:#94A3B8;padding:10px 14px;border:1px dashed #E2E8F0;border-radius:10px;">
                    No linked students.
                </div>
            @endforelse
        </div>
    </div>
</div>
