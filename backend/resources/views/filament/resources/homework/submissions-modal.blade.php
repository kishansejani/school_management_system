<div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="background:#f8fafc;border-bottom:1px solid #e5e7eb;text-align:left;color:#0F1E3D;">
                <th style="padding:10px 12px;">Roll</th>
                <th style="padding:10px 12px;">Adm No</th>
                <th style="padding:10px 12px;">Student Name</th>
                <th style="padding:10px 12px;">Status</th>
                <th style="padding:10px 12px;">Submitted At / Note</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                @php $sub = $submissions[$student->id] ?? null; @endphp
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:10px 12px;">{{ $student->roll_number ?? '-' }}</td>
                    <td style="padding:10px 12px;">{{ $student->admission_number }}</td>
                    <td style="padding:10px 12px;font-weight:600;color:#0F1E3D;">{{ $student->full_name }}</td>
                    <td style="padding:10px 12px;">
                        @if ($sub)
                            <span style="background:#dcfce7;color:#15803d;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;">Submitted</span>
                        @else
                            <span style="background:#fee2e2;color:#b91c1c;padding:3px 10px;border-radius:9999px;font-size:11px;font-weight:700;">Pending</span>
                        @endif
                    </td>
                    <td style="padding:10px 12px;color:#64748b;">
                        @if ($sub)
                            {{ $sub->submitted_at?->format('d M Y H:i') ?? 'Submitted' }}
                            @if ($sub->submission_text)
                                — {{ \Illuminate\Support\Str::limit($sub->submission_text, 60) }}
                            @endif
                        @else
                            Not submitted yet
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:20px;text-align:center;color:#64748b;">No students found in this Standard & Division.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
