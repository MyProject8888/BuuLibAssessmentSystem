@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')
@section('content')
    <!-- filter -->
    <div class="mb-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 bg-blue-900 p-2 sm:p-3 rounded-lg ">
            <div class="search-container">
                <form action="#" method="GET" class="relative w-full">
                    <div class="search-icon-wrapper">
                        <svg class="search-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" name="search" class="search-input text-xs sm:text-sm"
                        placeholder="ค้นหาชื่อแบบประเมิน...">
                </form>
            </div>
            <div class="grid grid-cols-2 gap-2 w-full sm:w-auto justify-items-end">
                <input type="date"
                    class="flex-1 md:flex-none bg-[#FFD700] text-black text-sm rounded-lg border-none focus:ring-2 focus:ring-yellow-300 shadow-sm py-2 px-3 hover:bg-yellow-500 transition cursor-pointer">

                <button id="dropdownDefaultButton" data-dropdown-toggle="Dropdown"
                    class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-3 sm:px-4 py-2.5 text-center inline-flex items-center justify-between w-full cursor-pointer"
                    type="button">
                    <span class="truncate mr-2">{{ 'ทั้งหมด' }}</span>
                    <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>
                <!-- Dropdown menu -->
                <div id="Dropdown" class="z-50 hidden bg-white rounded-lg shadow-lg w-44 absolute mt-2">
                    <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทั้งหมด</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ที่ต้องทำ</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทำแล้ว</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- table -->
    <div class="mb-6">
        <!-- ตัวนี้คือ container สำหรับ scroll -->
        <div class="overflow-x-auto overflow-y-auto max-h-125 border-amber-400">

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
                            $date = $item->Form_end_date->diffForHumans();
                            setlocale(LC_TIME, 'French');
                            echo $item->Form_end_date;
                            $end_time = $item->Form_end_date ? \Carbon\Carbon::parse($item->Form_end_date) : null;
                        @endphp
                        <tr class="bg-white border-b border-gray-200 hover:bg-yellow-50 transition">
                            <td class="px-6 py-4 font-medium text-lg text-center sm:text-left">
                                {{ $item->Form_name }}
                                {{ $item->Form_id }}
                            </td>

                            <td class="px-6 py-4 text-lg text-center">
                                {{ $date ? $date : '-' }} {{ $end_time ? $end_time->format('H:i') : '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if ($item->is_submitted)
                                    <span
                                        class="bg-green-100 text-green-800 text-xs font-medium px-4 py-1.5 rounded-full border border-green-400">
                                        ทำแล้ว
                                    </span>
                                @else
                                    <a href="#" class="inline-block">
                                        <span
                                            class="bg-red-100 text-red-800 text-xs font-medium px-4 py-1.5 rounded-full border border-red-400 hover:bg-red-200 cursor-pointer">
                                            ยังไม่ทำ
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
    </div>
    </div>



    <!-- paginatiom -->
    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
        <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
            แสดง {{ $assessments->firstItem() ?? 0 }} - {{ $assessments->lastItem() ?? 0 }} จาก {{ $assessments->total() }}
            รายการ
        </div>
        @if ($assessments->hasPages())
            <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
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

                @if ($start > 1)
                    <a href="{{ $assessments->url(1) }}"
                        class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
                    @if ($start > 2)
                        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                    @endif
                @endif

                @foreach (range($start, $end) as $page)
                    @if ($page == $assessments->currentPage())
                        <span
                            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{ $page }}</span>
                    @else
                        <a href="{{ $assessments->url($page) }}"
                            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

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

@endsection
