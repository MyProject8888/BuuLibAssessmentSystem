@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')
@section('content')
<!-- filter -->
<div class="mb-4 mt-4">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-blue-900 p-2 sm:p-3 rounded-lg">
        <div class="search-container w-full sm:w-auto sm:flex-1 sm:max-w-md">
            <div class="relative w-full">
                <form action="{{ route('overview') }}" method="GET">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input id="searchInput" type="text" value="{{ request('search') }}" name="search" class="block w-full p-2 pl-10 text-xs sm:text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 h-10" placeholder="ค้นหาชื่อแบบประเมิน...">
                </form>
            </div>
        </div>

        <form action="{{ route('overview') }}" method="GET" id="filterForm">
            <div class="flex flex-wrap gap-2 w-full sm:w-auto items-center justify-end">

                <div class="relative flex-1 sm:flex-none min-w-32.5">
                    <input type="date" id="dateFilter" value="{{ request('date') }}" name="date" placeholder="เลือกวันที่" onchange="document.getElementById('filterForm').submit()" class="w-full bg-[#FFD700] text-black text-sm rounded-lg border-none focus:ring-yellow-300 shadow-sm px-3 hover:bg-yellow-500 transition cursor-pointer h-10 text-center">
                </div>
                <div class="relative flex-1 sm:flex-none">
                    <input type="hidden" name="status" id="statusInput" value="{{ request('status', 'all') }}">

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
                            <li><a href="#" class="block px-4 py-2 hover:bg-yellow-100" onclick="updateDropdown('ทั้งหมด', 'all')">ทั้งหมด</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-yellow-100" onclick="updateDropdown('ที่ต้องทำ', 'pending')">ที่ต้องทำ</a></li>
                            <li><a href="#" class="block px-4 py-2 hover:bg-yellow-100" onclick="updateDropdown('ทำแล้ว', 'completed')">ทำแล้ว</a></li>
                        </ul>
                    </div>
                </div>
        </form>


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

<script>
    // Toggle Dropdown
    const dropdownButton = document.getElementById('dropdownDefaultButton');
    const dropdownMenu = document.getElementById('Dropdown');

    if (dropdownButton) {
        dropdownButton.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });

        // ปิด Dropdown เมื่อคลิกที่อื่น
        document.addEventListener('click', (e) => {
            if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
    }

    // ฟังก์ชันอัพเดท Dropdown และ Submit Form
    function updateDropdown(text, value) {
        // 1. อัพเดท UI
        document.getElementById('dropdownText').innerText = text;

        // 2. อัพเดทค่าใน Input Hidden
        document.getElementById('statusInput').value = value;

        // 3. ปิด Dropdown
        dropdownMenu.classList.add('hidden');

        // 4. สั่ง Submit Form เพื่อโหลดข้อมูลใหม่
        document.getElementById('filterForm').submit();
    }

</script>

<!-- table -->
<!-- ตัวนี้คือ container สำหรับ scroll -->
<div class="overflow-x-auto overflow-y-auto max-h-125 border-[#000000]">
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
                    {{ $item->Form_id }}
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
                    <span class="inline-block w-full sm:w-auto
                   bg-green-100 text-green-800
                   text-sm font-medium
                   px-4 py-2 rounded-full border border-green-400">
                        ทำแล้ว
                    </span>
                    @else
                    <a href="{{route('Form.take', $item->Form_id)}}" class="inline-block w-full sm:w-auto">
                        <span class="block bg-red-100 text-red-800
                       text-sm font-medium
                       px-4 py-2 rounded-full border border-red-400
                       hover:bg-red-200 text-center">
                            ยังไม่ได้ทำ
                        </span>
                    </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center py-10 text-gray-500">
                    ไม่พบข้อมูลแบบประเมิน
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<!-- paginatiom -->
<div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
    <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
        แสดง {{ $assessments->firstItem() ?? 0 }} - {{ $assessments->lastItem() ?? 0 }} จาก
        {{ $assessments->total() }}
        รายการ
    </div>
    @if ($assessments->hasPages())
    <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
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
@endsection
