@if ($paginator->hasPages())
    <div>
        <div class="sm:hidden">
            <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
                <ul class="flex flex-wrap items-center justify-center gap-1">
                    <li>
                        @if ($paginator->onFirstPage())
                            <span aria-hidden="true" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-bank-light bg-bank-bg text-bank-gray opacity-50">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-bank-light bg-white text-bank-navy shadow-sm transition hover:bg-bank-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bank-blue active:scale-95">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </a>
                        @endif
                    </li>

                    @if ($paginator->currentPage() > 1)
                        <li>
                            <a href="{{ $paginator->previousPageUrl() }}" aria-label="{{ __('Go to page :page', ['page' => $paginator->currentPage() - 1]) }}" class="inline-flex h-11 min-w-11 items-center justify-center rounded-full border border-bank-light bg-white px-2 text-sm font-medium text-bank-navy shadow-sm transition hover:bg-bank-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bank-blue active:scale-95">
                                {{ $paginator->currentPage() - 1 }}
                            </a>
                        </li>
                    @endif

                    <li>
                        <span aria-current="page" class="inline-flex h-11 min-w-11 items-center justify-center rounded-full border border-bank-blue bg-bank-blue px-2 text-sm font-semibold text-white shadow-sm">
                            {{ $paginator->currentPage() }}
                        </span>
                    </li>

                    @if ($paginator->hasMorePages())
                        <li>
                            <a href="{{ $paginator->nextPageUrl() }}" aria-label="{{ __('Go to page :page', ['page' => $paginator->currentPage() + 1]) }}" class="inline-flex h-11 min-w-11 items-center justify-center rounded-full border border-bank-light bg-white px-2 text-sm font-medium text-bank-navy shadow-sm transition hover:bg-bank-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bank-blue active:scale-95">
                                {{ $paginator->currentPage() + 1 }}
                            </a>
                        </li>
                    @endif

                    <li>
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-bank-light bg-white text-bank-navy shadow-sm transition hover:bg-bank-bg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bank-blue active:scale-95">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        @else
                            <span aria-hidden="true" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-bank-light bg-bank-bg text-bank-gray opacity-50">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        @endif
                    </li>
                </ul>
                <span class="sr-only">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
            </nav>
        </div>

        <div class="hidden sm:block">
            @include('vendor.pagination.queue-desktop')
        </div>
    </div>
@endif
