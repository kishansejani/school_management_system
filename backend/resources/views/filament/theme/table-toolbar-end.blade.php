@php
    $livewire = \Livewire\Livewire::current();
    $isTable = $livewire instanceof \Filament\Tables\Contracts\HasTable;
    $table = $isTable ? $livewire->getTable() : null;

    $pageOptions = $table ? $table->getPaginationPageOptions() : [10, 25, 50, 100];
    $currentPerPage = $isTable ? $livewire->getTableRecordsPerPage() : 10;

    $sortableColumns = [];
    if ($table) {
        foreach ($table->getColumns() as $col) {
            if ($col->isSortable()) {
                $sortableColumns[$col->getName()] = $col->getLabel();
            }
        }
    }

    $currentSortCol = $isTable ? ($livewire->getTableSortColumn() ?? array_key_first($sortableColumns)) : null;
    $currentSortDir = $isTable ? ($livewire->getTableSortDirection() ?? 'asc') : 'asc';
    $currentSortLabel = $sortableColumns[$currentSortCol] ?? ($currentSortCol ?: 'Default');
@endphp

@if ($isTable)
    <div class="sms-ta-toolbar-controls">
        @if (count($pageOptions) > 0)
            <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                <button type="button" @click="open = !open" class="sms-ta-select-pill">
                    <span class="sms-ta-select-prefix">Show:</span>
                    <span style="font-weight:600;color:var(--jc-primary,#0F1E3D);">{{ $currentPerPage === 'all' ? 'All' : $currentPerPage }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:13px;height:13px;color:#64748B;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="open" x-cloak class="sms-custom-dropdown" style="min-width:110px;">
                    @foreach ($pageOptions as $opt)
                        @php $isSel = (string) $currentPerPage === (string) $opt; @endphp
                        <button
                            type="button"
                            class="sms-custom-dropdown-item {{ $isSel ? 'is-active' : '' }}"
                            wire:click="$set('tableRecordsPerPage', {{ is_numeric($opt) ? $opt : "'{$opt}'" }})"
                            @click="open = false"
                        >
                            <span>{{ $opt === 'all' ? 'All' : $opt }}</span>
                            @if ($isSel)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px;"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        @if (count($sortableColumns) > 0)
            <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                <button type="button" @click="open = !open" class="sms-ta-select-pill">
                    <span class="sms-ta-select-prefix">Sort:</span>
                    <span style="font-weight:600;color:var(--jc-primary,#0F1E3D);">{{ $currentSortLabel }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:13px;height:13px;color:#64748B;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-show="open" x-cloak class="sms-custom-dropdown" style="min-width:170px;">
                    @foreach ($sortableColumns as $colName => $colLabel)
                        @php $isSel = $currentSortCol === $colName; @endphp
                        <button
                            type="button"
                            class="sms-custom-dropdown-item {{ $isSel ? 'is-active' : '' }}"
                            wire:click="sortTable('{{ $colName }}', '{{ $currentSortDir }}')"
                            @click="open = false"
                        >
                            <span>{{ $colLabel }}</span>
                            @if ($isSel)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px;"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" /></svg>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <button
                type="button"
                class="sms-ta-sort-dir-btn"
                title="Toggle sort direction ({{ $currentSortDir === 'desc' ? 'Descending' : 'Ascending' }})"
                wire:click="sortTable('{{ $currentSortCol }}', '{{ $currentSortDir === 'desc' ? 'asc' : 'desc' }}')"
            >
                @if ($currentSortDir === 'desc')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:15px;height:15px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:15px;height:15px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                @endif
            </button>
        @endif
    </div>
@endif
