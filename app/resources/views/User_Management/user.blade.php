@extends('Layouts.MainLayout')
@section('content')

<div class="p-6 -mt-10" >
    <div class="bg-white border border-blue-500 rounded-lg shadow-lg p-4 min-h-[600px]">
        <!-- Toolbar -->
        <div class="flex justify-between items-center mb-4 bg-blue-900 p-2 rounded-t-lg">
            <div class="flex items-center gap-2 w-1/2">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500" placeholder="ค้นหาชื่อหรืออีเมล">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-sm px-4 py-2 flex items-center">
                    ทั้งหมด
                    <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <button class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-sm px-4 py-2">
                    + เพิ่มผู้ใช้ใหม่
                </button>
                <button class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-sm px-4 py-2">
                    + นำเข้า
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg border border-blue-500">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-base text-black uppercase bg-[#FFD700]">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-center">ลำดับ</th>
                        <th scope="col" class="px-6 py-3">ชื่อผู้ใช้</th>
                        <th scope="col" class="px-6 py-3">อีเมล</th>
                        <th scope="col" class="px-6 py-3">สิทธิ</th>
                        <th scope="col" class="px-6 py-3 text-center">สถานะ</th>
                        <th scope="col" class="px-6 py-3 text-center">บัญชี</th>
                        <th scope="col" class="px-6 py-3 text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Row 1 -->
                    <tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100">
                        <td class="px-6 py-4 text-center font-medium">1</td>
                        <td class="px-6 py-4 font-medium text-gray-900">ณัฐวุฒิ มัติโก</td>
                        <td class="px-6 py-4">65160165@go.buu.ac.th</td>
                        <td class="px-6 py-4">Admin</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-400"></div>
                                    <span class="ml-2 text-sm font-medium text-green-600">ใช้งาน</span>
                                </label>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">บุคคลภายใน</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm1-5.034V12a1 1 0 0 1-2 0v-1.418a1 1 0 0 1 1.038-.999 1.436 1.436 0 0 0 1.488-1.441 1.501 1.501 0 1 0-3-.116.986.986 0 0 1-1.037.961 1 1 0 0 1-.96-1.037A3.5 3.5 0 1 1 11 11.466Z"/>
                                    </svg>
                                </a>
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100">
                        <td class="px-6 py-4 text-center font-medium">2</td>
                        <td class="px-6 py-4 font-medium text-gray-900">ณัฐวุฒิ มัติโก</td>
                        <td class="px-6 py-4">65160166@go.buu.ac.th</td>
                        <td class="px-6 py-4">Admin</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-400"></div>
                                    <span class="ml-2 text-sm font-medium text-red-500 bg-red-100 px-2 py-0.5 rounded">ไม่ใช้งาน</span>
                                </label>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">บุคคลภายใน</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm1-5.034V12a1 1 0 0 1-2 0v-1.418a1 1 0 0 1 1.038-.999 1.436 1.436 0 0 0 1.488-1.441 1.501 1.501 0 1 0-3-.116.986.986 0 0 1-1.037.961 1 1 0 0 1-.96-1.037A3.5 3.5 0 1 1 11 11.466Z"/>
                                    </svg>
                                </a>
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                     <!-- Row 3 -->
                    <tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100">
                        <td class="px-6 py-4 text-center font-medium">3</td>
                        <td class="px-6 py-4 font-medium text-gray-900">ณัฐวุฒิ มัติโก</td>
                        <td class="px-6 py-4">65160167@go.buu.ac.th</td>
                        <td class="px-6 py-4">SuperAdmin</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-400"></div>
                                    <span class="ml-2 text-sm font-medium text-green-600">ใช้งาน</span>
                                </label>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">บุคคลภายใน</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm1-5.034V12a1 1 0 0 1-2 0v-1.418a1 1 0 0 1 1.038-.999 1.436 1.436 0 0 0 1.488-1.441 1.501 1.501 0 1 0-3-.116.986.986 0 0 1-1.037.961 1 1 0 0 1-.96-1.037A3.5 3.5 0 1 1 11 11.466Z"/>
                                    </svg>
                                </a>
                                <a href="#" class="font-medium text-gray-600 hover:text-gray-900">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
