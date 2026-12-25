<div class="space-y-4 text-sm">
    <div class="grid grid-cols-2 gap-3 rounded-lg bg-gray-50 p-3 dark:bg-gray-800">
        <div>
            <div class="text-xs text-gray-500">Email</div>
            <div class="font-medium">{{ $family->user?->email ?? '—' }}</div>
        </div>
        <div>
            <div class="text-xs text-gray-500">Phone</div>
            <div class="font-medium">{{ $family->user?->phone ?? '—' }}</div>
        </div>
        <div class="col-span-2">
            <div class="text-xs text-gray-500">Address</div>
            <div class="font-medium">{{ $family->address ?? '—' }}</div>
        </div>
    </div>

    <div>
        <div class="mb-2 font-semibold">Children ({{ $family->students->count() }})</div>
        <div class="space-y-2">
            @forelse ($family->students as $student)
                <div class="flex items-center justify-between rounded-lg border border-gray-200 px-3 py-2 dark:border-gray-700">
                    <span class="font-medium">{{ $student->full_name }}</span>
                    <span class="text-xs text-gray-500">{{ $student->standard?->name }} - {{ $student->division?->name }} ({{ $student->admission_number }})</span>
                </div>
            @empty
                <div class="text-xs text-gray-400">No linked students.</div>
            @endforelse
        </div>
    </div>
</div>
