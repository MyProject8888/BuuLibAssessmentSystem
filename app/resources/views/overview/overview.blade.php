@extends('Layouts.MainLayout')
@section('title', 'ภาพรวม')
@section('content')
    <div class="mx-auto"> <!-- remove class max-w-6xl -->
        <!-- about filter -->
        <div class="px-5 py-7 rounded-lg shadow-md mb-6 flex flex-col md:flex-row  items-center gap-4 bg-blue-900">
            <!-- input search -->
            <div class="w-full md:w-1/3">
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="search"
                        class="block w-full p-2.5 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                        placeholder="ค้นหาชื่อแบบประเมิน..." required>
                </div>
            </div>

            <!-- filter -->
            <div class="flex gap-4 md:w-auto justify-start">
                <input class="bg-[#FFD700] text-black rounded-lg text-sm shadow-sm gap-2 hover:bg-yellow-400 transition"
                    type="date">
                </input>

                <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                    class="bg-[#FFD700] text-black font-medium rounded-lg text-sm px-4 py-2.5 shadow-sm inline-flex items-center hover:bg-yellow-400 transition"
                    type="button">
                    ที่ต้องทำ
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                    <ul class="py-2 text-sm text-gray-700">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทั้งหมด</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ที่ต้องทำ</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทำแล้ว</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
