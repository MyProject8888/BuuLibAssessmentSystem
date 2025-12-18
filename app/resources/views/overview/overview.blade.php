@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')
@section('content')
    <div class="hight" style="background-color: aqua; max-height: 100%; height: 600px; overflow: auto;">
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
                        <span
                            class="truncate mr-2">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
                        <svg class="w-3.5 h-3.5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 10 6">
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
        {{ $assessments }}
        <div class="relative overflow-x-auto rounded-lg shadow-md border border-gray-200 bg-white mt-6">

            <table class="w-full text-sm text-left rtl:text-right text-gray-800">
                <thead class="text-base text-gray-900 uppercase bg-[#FFD700] border-b border-black">
                    <tr>
                        <th class="px-6 py-4 text-center">แบบประเมิน</th>
                        <th class="px-6 py-4 text-center">วันที่หมดเวลา</th>
                        <th class="px-6 py-4 text-center">ผลประเมิน</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($assessments as $item)
                        <tr class="bg-white border-b border-gray-200 hover:bg-yellow-50 transition">

                            <td class="px-6 py-4 font-medium text-lg text-center md:text-left">
                                {{ $item->Form_name }}
                            </td>

                            <td class="px-6 py-4 text-lg text-center">
                                {{ $item->Form_end_date }}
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

        <div class="mt-4">
            {{ $assessments->links() }}
        </div>
        @foreach ($assessments as $form)
            <div>
                <h3>{{ $form }}</h3>

                @if ($form->is_submitted)
                    <span class="text-green-600">✔ ทำแล้ว</span>
                @else
                    <a href="#" class="text-blue-600">เริ่มทำแบบประเมิน</a>
                @endif
            </div>
        @endforeach
    </div>


@endsection
