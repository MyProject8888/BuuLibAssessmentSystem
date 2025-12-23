@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')

@section('content')
<div class="mb-4 mt-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-blue-900 p-2 sm:p-3 rounded-lg">

        <div class="search-container w-full sm:w-auto sm:flex-1 sm:max-w-md">
            <div class="relative w-full">
                <form onsubmit="return false;">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input id="searchInput" ajax-filter type="text" value="{{ request('search') }}" name="search" class="block w-full p-2 pl-10 text-xs sm:text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 h-10" placeholder="ค้นหาชื่อแบบประเมิน...">
                </form>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 w-full sm:w-auto items-center justify-end">

            <div class="relative flex-1 sm:flex-none min-w-32.5">
                <input type="date" id="dateFilter" value="{{ request('date') }}" name="date" class="w-full bg-[#FFD700] text-black text-sm rounded-lg border-none focus:ring-yellow-300 shadow-sm px-3 hover:bg-yellow-500 transition cursor-pointer h-10 text-center">
            </div>

            <div class="relative flex-1 sm:flex-none">
                <button id="dropdownDefaultButton" data-dropdown-toggle="Dropdown" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-3 text-center inline-flex items-center justify-between w-full cursor-pointer min-w-27.5 h-10" type="button">
                    <span class="truncate mr-2" id="dropdownText">
                        @switch(request('status'))
                        @case('pending') ที่ต้องทำ @break
                        @case('completed') ทำแล้ว @break
                        @default ทั้งหมด
                        @endswitch
                    </span>
                    <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                <div id="Dropdown" class="z-50 hidden bg-white rounded-lg shadow-lg w-44 absolute right-0 mt-2 border border-gray-100">
                    <ul class="py-2 text-sm text-gray-700">
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}" class="block px-4 py-2 hover:bg-yellow-100 ajax-filter">ทั้งหมด</a>
                        </li>
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}" class="block px-4 py-2 hover:bg-yellow-100 ajax-filter">ที่ต้องทำ</a>
                        </li>
                        <li>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}" class="block px-4 py-2 hover:bg-yellow-100 ajax-filter">ทำแล้ว</a>
                        </li>
                    </ul>
                </div>
            </div>

            @if(request('search') || request('date') || (request('status') && request('status') !== 'all'))
            <a href="{{ route('overview') }}" class="h-10 px-3 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs sm:text-sm transition shadow-sm whitespace-nowrap" title="ล้างตัวกรองทั้งหมด">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                ล้างค่า
            </a>
            @endif
        </div>
    </div>
</div>

<div id="tableOverview">
    <div class="overflow-x-auto overflow-y-auto max-h-125 border-[#000000] rounded-lg">
        <table class="w-full text-sm text-gray-800">
            <thead class="text-base text-gray-900 uppercase bg-[#FFD700] border-b border-black sticky top-0 z-10">
                <tr>
                    <th class="px-6 py-4 text-center">แบบประเมิน</th>
                    <th class="px-6 py-4 text-center">วันที่หมดเวลา</th>
                    <th class="px-6 py-4 text-center">ผลประเมิน</th>
                </tr>
            </thead>

            <tbody>
                @forelse($assessments as $item)
                @php
                \Carbon\Carbon::setLocale('th');
                $end = $item->Form_end_date ? \Carbon\Carbon::parse($item->Form_end_date) : null;
                $thaiYear = $end ? $end->year + 543 : null;
                @endphp
                <tr class="bg-white border-b border-gray-200 hover:bg-yellow-50 transition">
                    <td class="px-6 py-4 font-medium text-lg text-center sm:text-left">
                        {{ $item->Form_name }}
                    </td>

                    <td class="px-6 py-4 text-lg text-center">
                        @if ($end)
                        {{ $end->translatedFormat('d F') }} {{ $thaiYear }} {{ $end->translatedFormat('H:i') }}
                        <br>
                        <span class="text-sm text-gray-500">
                            ({{ $end->diffForHumans() }})
                        </span>
                        @else
                        -
                        @endif
                    </td>

                    <td class="px-6 py-4 text-center">
                        @if ($item->is_submitted)
                        <span class="inline-block w-full sm:w-auto bg-green-100 text-green-800 text-sm font-medium px-4 py-2 rounded-full border border-green-400">
                            ทำแล้ว
                        </span>
                        @else
                        <a href="{{route('Form.take', $item->Form_id)}}" class="inline-block w-full sm:w-auto">
                            <span class="block bg-red-100 text-red-800 text-sm font-medium px-4 py-2 rounded-full border border-red-400 hover:bg-red-200 text-center">
                                ยังไม่ได้ทำ
                            </span>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr class="bg-white">
                    <td colspan="3" class="text-center py-10 text-gray-500">
                        ไม่พบข้อมูลแบบประเมิน
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="ajax-pagination mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
        <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
            แสดง {{ $assessments->firstItem() ?? 0 }} - {{ $assessments->lastItem() ?? 0 }} จาก {{ $assessments->total() }} รายการ
        </div>

        @if ($assessments->hasPages())
        <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center ajax-pagination">
            {{-- Previous Page Link --}}
            @if ($assessments->onFirstPage())
            <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
            @else
            <a href="{{ $assessments->previousPageUrl() }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
            @endif

            {{-- Pagination Elements --}}
            @php
            $start = max(1, $assessments->currentPage() - 1);
            $end = min($assessments->lastPage(), $assessments->currentPage() + 1);
            @endphp

            @if ($start > 1)
            <a href="{{ $assessments->url(1) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
            @if ($start > 2)
            <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
            @endif
            @endif

            @foreach (range($start, $end) as $page)
            @if ($page == $assessments->currentPage())
            <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{ $page }}</span>
            @else
            <a href="{{ $assessments->url($page) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $page }}</a>
            @endif
            @endforeach

            @if ($end < $assessments->lastPage())
                @if ($end < $assessments->lastPage() - 1)
                    <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                    @endif
                    <a href="{{ $assessments->url($assessments->lastPage()) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $assessments->lastPage() }}</a>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($assessments->hasMorePages())
                    <a href="{{ $assessments->nextPageUrl() }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
                    @else
                    <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
                    @endif
        </nav>
        @endif
    </div>
</div>
<script>
    // 1. Dropdown Toggle Logic (UI Only)
    const dropdownButton = document.getElementById('dropdownDefaultButton');
    const dropdownMenu = document.getElementById('Dropdown');

    if (dropdownButton && dropdownMenu) {
        dropdownButton.addEventListener('click', (e) => {
            e.stopPropagation(); // กันไม่ให้ event bubble ไปที่ document
            dropdownMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
    }

    // 2. AJAX Logic
    (function() {
        const wrapperTable = 'tableOverview'; // ID ของกล่องที่จะอัปเดต
        const searchInput = document.getElementById('searchInput');
        const dateInput = document.getElementById('dateFilter');

        // ฟังก์ชันหน่วงเวลา (Debounce)
        const debounce = (fn, wait) => {
            let t;
            return (...a) => {
                clearTimeout(t);
                t = setTimeout(() => fn(...a), wait);
            }
        };

        // ฟังก์ชันดึงข้อมูลใหม่
        async function fetchAndReplace(url, pushState = true) {
            try {
                // เพิ่ม Overlay หรือ Loading state ตรงนี้ได้ถ้าต้องการ
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) throw new Error('Network response was not ok');

                const txt = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(txt, 'text/html');

                // เปลี่ยนเนื้อหาใน Wrapper (ตาราง + Pagination)
                const newWrap = doc.getElementById(wrapperTable);
                const oldWrap = document.getElementById(wrapperTable);
                if (newWrap && oldWrap) {
                    oldWrap.innerHTML = newWrap.innerHTML;
                }

                // อัปเดตส่วนปุ่ม Filter (เพื่อให้ชื่อปุ่มเปลี่ยนตามค่าที่เลือก)
                const newBtnText = doc.getElementById('dropdownText');
                const oldBtnText = document.getElementById('dropdownText');
                if (newBtnText && oldBtnText) oldBtnText.innerHTML = newBtnText.innerHTML;

                // อัปเดตปุ่ม Clear Filter (ถ้ามี)
                const newFilterContainer = doc.querySelector('.flex.flex-wrap.gap-2'); // จับ Parent ของปุ่ม
                const oldFilterContainer = document.querySelector('.flex.flex-wrap.gap-2');
                if (newFilterContainer && oldFilterContainer) oldFilterContainer.innerHTML = newFilterContainer.innerHTML;


                // ปิด Dropdown ถ้าเปิดอยู่
                if (dropdownMenu) dropdownMenu.classList.add('hidden');

                if (pushState) history.pushState(null, '', url);

            } catch (e) {
                console.error('AJAX Error:', e);
                // ถ้า Error ให้ Redirect ปกติ (Fallback)
                window.location.href = url;
            }
        }

        // Event: Search Input (พิมพ์แล้วรอ 0.5วิ)
        if (searchInput) {
            const doSearch = debounce(() => {
                const params = new URLSearchParams(window.location.search);
                params.set('search', searchInput.value || '');
                // Reset page เมื่อค้นหาใหม่
                params.delete('page');
                fetchAndReplace(`${window.location.pathname}?${params.toString()}`);
            }, 500);

            searchInput.addEventListener('input', doSearch);
        }

        // Event: Date Input (เปลี่ยนวันที่ปุ๊บ โหลดปั๊บ)
        if (dateInput) {
            dateInput.addEventListener('change', () => {
                const params = new URLSearchParams(window.location.search);
                if (dateInput.value) {
                    params.set('date', dateInput.value);
                } else {
                    params.delete('date');
                }
                params.delete('page'); // Reset page
                fetchAndReplace(`${window.location.pathname}?${params.toString()}`);
            });
        }

        // Event: Click Interception (สำหรับ Pagination และ Dropdown Links)
        document.addEventListener('click', function(e) {
            // หา Link ที่เป็น ajax-filter หรือ Link ที่อยู่ใน Pagination
            const link = e.target.closest('a.ajax-filter') || e.target.closest('.ajax-pagination a');

            if (link) {
                e.preventDefault(); // ห้ามเปลี่ยนหน้า
                const href = link.getAttribute('href');
                if (href && href !== '#') {
                    fetchAndReplace(href);
                }
            }
        });

        // Event: Back/Forward Browser Button
        window.addEventListener('popstate', () => {
            fetchAndReplace(window.location.href, false);
        });

    })();

</script>
@endsection
