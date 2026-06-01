@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}"
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-700 dark:text-slate-300">
            Showing
            @if ($paginator->firstItem())
                <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $paginator->firstItem() }}</span>
                to
                <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            of
            <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $paginator->total() }}</span>
            results
        </p>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <span
                    class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-900 px-3 py-2 text-sm font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                    class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-800 px-3 py-2 text-sm font-medium text-slate-100 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @php
                $pageLinks = $paginator
                    ->linkCollection()
                    ->reject(fn($link) => in_array($link['label'], [__('pagination.previous'), __('pagination.next')]));
            @endphp

            @foreach ($pageLinks as $element)
                @if (is_null($element['page']))
                    <span
                        class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-900 px-3 py-2 text-sm font-medium text-slate-400">
                        {{ $element['label'] }}
                    </span>
                @elseif ($element['active'])
                    <span aria-current="page"
                        class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-700 px-3 py-2 text-sm font-semibold text-slate-100">
                        {{ $element['label'] }}
                    </span>
                @else
                    <a href="{{ $element['url'] }}"
                        class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-800 px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500">
                        {{ $element['label'] }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                    class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-800 px-3 py-2 text-sm font-medium text-slate-100 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span
                    class="inline-flex items-center rounded-lg border border-slate-700/80 bg-slate-900 px-3 py-2 text-sm font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>
    </nav>
@endif
