@props([
    'currentPageOptionProperty' => 'tableRecordsPerPage',
    'extremeLinks' => false,
    'paginator',
    'pageOptions' => [],
    'loadingTargets' => [],
])

@php
    use Illuminate\Contracts\Pagination\CursorPaginator;
    use Illuminate\Pagination\LengthAwarePaginator;
    use Illuminate\Support\Number;

    $isSimple = ! $paginator instanceof LengthAwarePaginator;
    $loadingTargets = array_unique([...$loadingTargets, 'previousPage', 'gotoPage', 'setPage', 'nextPage', 'paginators', $currentPageOptionProperty]);
    $wireLoadingTargets = implode(',', $loadingTargets);
@endphp

<nav
    aria-label="{{ __('filament::components/pagination.label') }}"
    {{
        $attributes->class([
            'fi-pagination sms-pagination',
            'fi-simple' => $isSimple,
        ])
    }}
>
    <div class="sms-pagination-summary">
        @if (! $isSimple)
            Page {{ Number::format($paginator->currentPage()) }} of {{ Number::format(max(1, $paginator->lastPage())) }} &middot; {{ Number::format($paginator->total()) }} total
        @endif
    </div>

    <div class="sms-pagination-controls">
        @php
            $prevAction = $paginator instanceof CursorPaginator
                ? "setPage('{$paginator->previousCursor()?->encode()}', '{$paginator->getCursorName()}')"
                : "previousPage('{$paginator->getPageName()}')";
            $nextAction = $paginator instanceof CursorPaginator
                ? "setPage('{$paginator->nextCursor()?->encode()}', '{$paginator->getCursorName()}')"
                : "nextPage('{$paginator->getPageName()}')";
        @endphp

        <button
            type="button"
            @disabled($paginator->onFirstPage())
            wire:click="{{ $prevAction }}"
            wire:key="{{ $this->getId() }}.pagination.previous"
            wire:target="{{ $wireLoadingTargets }}"
            class="sms-pg-nav-btn {{ $paginator->onFirstPage() ? 'is-disabled' : '' }}"
        >
            Previous
        </button>

        @if (! $isSimple)
            <ol class="sms-pg-numbers">
                @if ($paginator->hasPages())
                    @foreach ($paginator->render()->offsetGet('elements') as $element)
                        @if (is_string($element))
                            <li><span class="sms-pg-ellipsis">{{ $element }}</span></li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                <li>
                                    <button
                                        type="button"
                                        wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                        wire:key="{{ $this->getId() }}.pagination.{{ $paginator->getPageName() }}.{{ $page }}"
                                        wire:target="{{ $wireLoadingTargets }}"
                                        class="sms-pg-num-btn {{ $page === $paginator->currentPage() ? 'is-active' : '' }}"
                                    >
                                        {{ $page }}
                                    </button>
                                </li>
                            @endforeach
                        @endif
                    @endforeach
                @else
                    <li>
                        <button type="button" class="sms-pg-num-btn is-active" disabled>1</button>
                    </li>
                @endif
            </ol>
        @endif

        <button
            type="button"
            @disabled(! $paginator->hasMorePages())
            wire:click="{{ $nextAction }}"
            wire:key="{{ $this->getId() }}.pagination.next"
            wire:target="{{ $wireLoadingTargets }}"
            class="sms-pg-nav-btn {{ ! $paginator->hasMorePages() ? 'is-disabled' : '' }}"
        >
            Next
        </button>
    </div>
</nav>
