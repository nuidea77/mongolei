@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
        <p class="text-slate-500">
            @if (method_exists($paginator, 'total'))
                {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
            @else
                Page {{ $paginator->currentPage() }}
            @endif
        </p>
        <div class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-md border border-slate-200 px-3 py-1.5 text-slate-300">‹ Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md border border-slate-200 bg-white px-3 py-1.5 hover:bg-slate-50">‹ Previous</a>
            @endif

            @isset($elements)
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-slate-400">{{ $element }}</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="rounded-md bg-slate-900 px-3 py-1.5 font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="rounded-md border border-slate-200 bg-white px-3 py-1.5 hover:bg-slate-50">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endisset

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md border border-slate-200 bg-white px-3 py-1.5 hover:bg-slate-50">Next ›</a>
            @else
                <span class="rounded-md border border-slate-200 px-3 py-1.5 text-slate-300">Next ›</span>
            @endif
        </div>
    </nav>
@endif
