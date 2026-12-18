@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-4 border-t border-[#E8E8EC] pt-5">
        <div class="flex flex-1 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex cursor-not-allowed items-center rounded-lg border border-[#E8E8EC] bg-[#F5F5F8] px-3.5 py-2 text-sm font-medium text-[#A3A3A3]">
                    Previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center rounded-lg border border-[#E8E8EC] bg-white px-3.5 py-2 text-sm font-medium text-[#171717] transition-colors duration-150 hover:border-[#D0D0D8] hover:bg-[#F5F5F8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                    Previous
                </a>
            @endif

            <span class="text-xs tabular-nums text-[#737373]">
                Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center rounded-lg border border-[#E8E8EC] bg-white px-3.5 py-2 text-sm font-medium text-[#171717] transition-colors duration-150 hover:border-[#D0D0D8] hover:bg-[#F5F5F8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                    Next
                </a>
            @else
                <span class="inline-flex cursor-not-allowed items-center rounded-lg border border-[#E8E8EC] bg-[#F5F5F8] px-3.5 py-2 text-sm font-medium text-[#A3A3A3]">
                    Next
                </span>
            @endif
        </div>

        <div class="hidden w-full items-center justify-between gap-4 sm:flex">
            <p class="text-[13px] tabular-nums text-[#737373]">
                Showing
                @if ($paginator->firstItem())
                    <span class="font-medium text-[#171717]">{{ $paginator->firstItem() }}</span>
                    to
                    <span class="font-medium text-[#171717]">{{ $paginator->lastItem() }}</span>
                @else
                    {{ $paginator->count() }}
                @endif
                of
                <span class="font-medium text-[#171717]">{{ $paginator->total() }}</span>
                results
            </p>

            <div class="inline-flex items-center gap-1 rounded-lg border border-[#E8E8EC] bg-white p-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md text-[#D4D4D8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex h-8 items-center px-2 text-xs text-[#737373]">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md bg-[#5038F5] px-2.5 text-[13px] font-medium tabular-nums text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="inline-flex h-8 min-w-8 items-center justify-center rounded-md px-2.5 text-[13px] font-medium tabular-nums text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-md text-[#525252] transition-colors duration-150 hover:bg-[#F5F5F8] hover:text-[#171717] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5038F5]/40">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md text-[#D4D4D8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
