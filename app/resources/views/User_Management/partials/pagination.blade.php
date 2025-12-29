{{-- Pagination Section --}}
<div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
    <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
        แสดง {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} จาก {{ $users->total() }} รายการ
    </div>

    @if ($users->hasPages())
    <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
        {{-- Previous Page Link --}}
        @if ($users->onFirstPage())
        <span
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
        @else
        <a href="javascript:void(0)" data-page="{{ $users->currentPage() - 1 }}"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
        @endif

        {{-- Pagination Elements: แสดงหมายเลขหน้าแบบย่อ --}}
        @php
        $start = max(1, $users->currentPage() - 1);
        $end = min($users->lastPage(), $users->currentPage() + 1);
        @endphp

        @if($start > 1)
        <a href="javascript:void(0)" data-page="1"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
        @if($start > 2)
        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
        @endif
        @endif

        @foreach (range($start, $end) as $page)
        @if ($page == $users->currentPage())
        <span
            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{
            $page }}</span>
        @else
        <a href="javascript:void(0)" data-page="{{ $page }}"
            class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
            $page }}</a>
        @endif
        @endforeach

        @if($end < $users->lastPage())
            @if($end < $users->lastPage() - 1)
                <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                @endif
                <a href="javascript:void(0)" data-page="{{ $users->lastPage() }}"
                    class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
                    $users->lastPage() }}</a>
                @endif

                {{-- Next Page Link --}}
                @if ($users->hasMorePages())
                <a href="javascript:void(0)" data-page="{{ $users->currentPage() + 1 }}"
                    class="pagination-link px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
                @else
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
                @endif
    </nav>
    @endif
</div>
