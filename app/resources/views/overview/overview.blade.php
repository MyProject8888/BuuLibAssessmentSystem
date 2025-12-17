@extends('Layouts.MainLayout')
@section('content')
    <div class="max-w-5xl mx-auto border border-gray-300 rounded-lg overflow-hidden shadow-sm">

        <div class="bg-custom-blue p-4 flex flex-col md:flex-row justify-between items-center gap-4">

            <div class="w-full md:w-1/3">
                <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="search" id="default-search"
                        class="block w-full p-2.5 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                        placeholder="search" required>
                </div>
            </div>

            <div class="flex gap-2 w-full md:w-auto justify-end">

                <div class="relative">
                    <button
                        class="bg-custom-yellow text-black font-medium rounded-lg text-sm px-4 py-2.5 text-center inline-flex items-center gap-2"
                        type="button">
                        2025-11-13
                        <svg class="w-4 h-4 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M6 2a1 1 0 0 0-1 1v1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1V3a1 1 0 1 0-2 0v1H7V3a1 1 0 0 0-1-1Zm0 5a1 1 0 0 0 0 2h8a1 1 0 1 0 0-2H6Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                    class="bg-custom-yellow text-black font-medium rounded-lg text-sm px-4 py-2.5 text-center inline-flex items-center"
                    type="button">
                    ที่ต้องทำ
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>

                <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                    <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทั้งหมด</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ที่ต้องทำ</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100">ทำแล้ว</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-800">
                <thead class="text-base text-gray-900 uppercase bg-custom-yellow border-b border-black">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-bold text-center">
                            แบบประเมิน
                        </th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">
                            วันที่หมดเวลา
                        </th>
                        <th scope="col" class="px-6 py-3 font-bold text-center">
                            ผลประเมิน
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-custom-cream border-b border-gray-300">
                        <td class="px-6 py-4 font-medium text-lg text-center md:text-left">
                            แบบประเมิน1
                        </td>
                        <td class="px-6 py-4 text-lg text-center">
                            11/17/2025
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span
                                class="bg-red-200 text-red-800 text-xs font-medium px-4 py-1 rounded-full border border-red-300">
                                ยังไม่ทำ
                            </span>
                        </td>
                    </tr>
                    <tr class="bg-white border-b border-gray-300">
                        <td class="px-6 py-4 font-medium text-lg text-center md:text-left">
                            แบบประเมิน2
                        </td>
                        <td class="px-6 py-4 text-lg text-center">
                            11/17/2025
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span
                                class="bg-red-200 text-red-800 text-xs font-medium px-4 py-1 rounded-full border border-red-300">
                                ยังไม่ทำ
                            </span>
                        </td>
                    </tr>
                    <tr class="bg-custom-cream border-b border-gray-300">
                        <td class="px-6 py-4 font-medium text-lg text-center md:text-left">
                            แบบประเมิน3
                        </td>
                        <td class="px-6 py-4 text-lg text-center">
                            11/17/2025
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span
                                class="bg-green-200 text-green-800 text-xs font-medium px-5 py-1 rounded-full border border-green-300">
                                ทำแล้ว
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="h-64 bg-white"></div>
    </div>
@endsection
