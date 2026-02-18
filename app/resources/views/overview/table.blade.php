<!-- table -->
<style>
    .bg-parimary {
        background-color: var(--color-primary);
    }

    .bg-secondary {
        background-color: var(--color-secondary);
    }

    .text-danger {
        color: var(--color-danger);
    }

    .text-success {
        color: var(--color-success);
    }
</style>
<div class="overflow-x-auto overflow-y-auto rounded-lg max-h-96 md:max-h-125">
    <table class="w-full text-sm text-gray-800">
        <thead class="text-base text-gray-900 uppercase bg-parimary border-b border-black sticky top-0 z-10">
            <tr>
                <th class="px-6 py-4 text-center whitespace-nowrap">ลำดับ</th>
                <th class="px-6 py-4 text-center whitespace-nowrap">แบบประเมิน</th>
                <th class="px-6 py-4 text-center whitespace-nowrap">วันที่หมดเวลา</th>
                <th class="px-6 py-4 text-center whitespace-nowrap">ผลประเมิน</th>
            </tr>
        </thead>

        <tbody>
            @forelse($assessments as $key => $assess)
                @php
                    \Carbon\Carbon::setLocale('th');
                    $end = $assess->Form_end_date ? \Carbon\Carbon::parse($assess->Form_end_date) : null;
                    $thaiYear = $end ? $end->year + 543 : null;
                @endphp
                <tr class="bg-secondary border-b border-gray-200 hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-medium text-lg text-center whitespace-nowrap">
                        {{ $assessments->firstItem() + $key }}
                    </td>
                    <td class="px-6 py-4 font-medium text-lg text-center sm:text-left whitespace-nowrap">
                        {{ $assess->Form_name }}
                    </td>

                    <td class="px-6 py-4 text-lg text-center whitespace-nowrap">
                        @if ($end)
                            {{ $end->translatedFormat('d F') }} {{ $thaiYear }}
                            {{ $end->translatedFormat('H:i') }}
                            <br>
                            <span class="text-sm text-gray-500">
                                ({{ $end->diffForHumans() }})
                            </span>
                        @else
                            -
                        @endif
                    </td>

                    <td class="px-6 py-4 text-center whitespace-nowrap">
                        @if ($assess->is_submitted)
                            <span
                                class="inline-block w-full sm:w-auto bg-green-100 text-success text-sm font-medium px-4 py-2 rounded-full border border-green-400">
                                ทำแล้ว
                            </span>
                        @else
                            <a href="{{ route('Form.take', $assess->Form_uuid) }}"
                                class="inline-block w-full sm:w-auto whitespace-nowrap">
                                <span
                                    class="block bg-red-100 text-danger text-sm font-medium px-4 py-2 rounded-full border border-red-400 hover:bg-red-200 text-center">
                                    ยังไม่ได้ทำ
                                </span>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr class="bg-secondary">
                    <td colspan="4" class="text-center py-10 text-gray-500">
                        <div class="flex flex-col items-center justify-center h-64">
                            <span class="text-lg">ไม่พบข้อมูลแบบประเมิน</span>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
    <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
        แสดง {{ $assessments->firstItem() ?? 0 }} - {{ $assessments->lastItem() ?? 0 }} จาก
        {{ $assessments->total() }} รายการ
    </div>

    @if ($assessments->hasPages())
        {{-- class 'pagination' เพื่อให้ jQuery ในหน้า index ดักจับ event ได้ --}}
        <nav class="pagination flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">

            {{-- Previous Page Link --}}
            @if ($assessments->onFirstPage())
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
            @else
                <a href="{{ $assessments->previousPageUrl() }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
            @endif

            {{-- Pagination Elements --}}
            @php
                $start = max(1, $assessments->currentPage() - 1);
                $end = min($assessments->lastPage(), $assessments->currentPage() + 1);
            @endphp

            {{-- ปุ่มหน้าแรก (ถ้าไม่อยู่ในช่วง Loop) --}}
            @if ($start > 1)
                <a href="{{ $assessments->url(1) }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
                @if ($start > 2)
                    <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                @endif
            @endif

            {{-- Loop เลขหน้า --}}
            @foreach (range($start, $end) as $page)
                @if ($page == $assessments->currentPage())
                    <span
                        class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{ $page }}</span>
                @else
                    <a href="{{ $assessments->url($page) }}"
                        class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $page }}</a>
                @endif
            @endforeach

            {{-- ปุ่มหน้าสุดท้าย (ถ้าไม่อยู่ในช่วง Loop) --}}
            @if ($end < $assessments->lastPage())
                @if ($end < $assessments->lastPage() - 1)
                    <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                @endif
                <a href="{{ $assessments->url($assessments->lastPage()) }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $assessments->lastPage() }}</a>
            @endif

            {{-- Next Page Link --}}
            @if ($assessments->hasMorePages())
                <a href="{{ $assessments->nextPageUrl() }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
            @else
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
            @endif
        </nav>
    @endif
</div>
