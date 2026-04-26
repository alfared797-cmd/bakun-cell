@if ($paginator->total() > 0)
    <nav class="flex items-center justify-between" role="navigation" aria-label="Pagination Navigation">
        <!-- Mobile/Small screen view (Only show if multiple pages) -->
        @if ($paginator->hasPages())
        <div class="flex justify-between flex-1 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-gray-400 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-xl">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-[#0f76cd] transition-colors shadow-sm">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-[#0f76cd] transition-colors shadow-sm">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-bold text-gray-400 bg-gray-50 border border-gray-200 cursor-not-allowed rounded-xl">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>
        @endif

        <!-- Desktop View -->
        <div class="{{ $paginator->hasPages() ? 'hidden sm:flex-1 sm:flex sm:items-center sm:justify-between' : 'w-full flex items-center justify-between' }}">
            <div>
                <p class="text-sm text-gray-500 font-medium">
                    Menampilkan
                    <span class="font-extrabold text-[#14325a]">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-extrabold text-[#14325a]">{{ $paginator->lastItem() }}</span>
                    dari
                    <span class="font-extrabold text-[#14325a]">{{ $paginator->total() }}</span>
                    data
                </p>
            </div>

            @if ($paginator->hasPages())
            <div>
                <span class="relative z-0 inline-flex shadow-sm rounded-xl space-x-1 p-1 bg-gray-50/50 border border-gray-100">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 bg-transparent cursor-not-allowed sm:inline-flex" aria-hidden="true">
                                <i class="fa-solid fa-chevron-left text-[12px]"></i>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-3 py-2 text-sm font-bold text-gray-500 bg-white border border-gray-200 rounded-lg hover:bg-white hover:text-[#0f76cd] focus:z-10 focus:outline-none focus:ring ring-blue-500/20 active:bg-gray-100 active:text-gray-700 transition-all shadow-sm" aria-label="{{ __('pagination.previous') }}">
                            <i class="fa-solid fa-chevron-left text-[12px]"></i>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-gray-400 bg-transparent cursor-default">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-extrabold text-white bg-[#0f76cd] rounded-lg cursor-default shadow-md shadow-blue-500/30">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 text-sm font-bold text-gray-600 bg-transparent rounded-lg hover:bg-white hover:text-[#0f76cd] focus:z-10 focus:outline-none transition-all border border-transparent hover:border-gray-200 hover:shadow-sm" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-3 py-2 text-sm font-bold text-gray-500 bg-white border border-gray-200 rounded-lg hover:bg-white hover:text-[#0f76cd] focus:z-10 focus:outline-none focus:ring ring-blue-500/20 active:bg-gray-100 active:text-gray-700 transition-all shadow-sm" aria-label="{{ __('pagination.next') }}">
                            <i class="fa-solid fa-chevron-right text-[12px]"></i>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 bg-transparent cursor-not-allowed sm:inline-flex" aria-hidden="true">
                                <i class="fa-solid fa-chevron-right text-[12px]"></i>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
            @endif
        </div>
    </nav>
@endif
