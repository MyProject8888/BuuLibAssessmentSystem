@extends('Layouts.MainLayout')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header Section --}}
        <div class="relative flex items-center justify-between mb-6">
            {{-- Back Button (Left) --}}
            <div class="flex-shrink-0">
                <a href="{{ url()->previous() }}"
                    class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-100 transition duration-300 bg-white font-semibold">
                    กลับ
                </a>
            </div>

            {{-- Title (Center) --}}
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <h1 class="text-2xl font-bold text-gray-800">ชื่อแบบประเมิน</h1>
            </div>

            {{-- Share Button (Right) --}}
            <div class="flex-shrink-0">
                <button
                    class="flex items-center gap-2 px-6 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-100 transition duration-300 bg-white shadow-sm font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                    แชร์
                </button>
            </div>
        </div>

        {{-- Search and Filter Section --}}
        <div class="bg-[#003366] p-4 rounded-lg shadow-md mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="relative w-full md:w-2/3">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                    class="block w-full pl-10 pr-3 py-2 border-none rounded-md leading-5 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-0 sm:text-sm"
                    placeholder="search">
            </div>

            <div class="w-full md:w-auto min-w-[150px]">
                <select
                    class="block w-full pl-3 pr-10 py-2 text-base border-none focus:outline-none focus:ring-0 sm:text-sm rounded-md bg-[#FFD700] text-gray-900 font-bold">
                    <option>ลำดับ</option>
                    <option>วันที่ล่าสุด</option>
                    <option>ชื่อ A-Z</option>
                </select>
            </div>
        </div>

        {{-- Data Table --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-300">
            <table class="w-full table-fixed border-collapse">
                <thead class="bg-[#FFD200]">
                    <tr>
                        <th class="w-24 px-4 py-4 text-center text-lg font-bold text-gray-900 border-r border-gray-400">
                            ลำดับ
                        </th>
                        <th class="px-4 py-4 text-center text-lg font-bold text-gray-900 border-r border-gray-400">
                            รายชื่อผู้ทำแบบประเมิน
                        </th>
                        <th class="w-48 px-4 py-4 text-center text-lg font-bold text-gray-900">
                            วันที่ทำ
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @if(isset($users) && count($users) > 0)
                        @foreach($users as $index => $user)
                            <tr class="{{ $index % 2 == 0 ? 'bg-[#FFFBEB]' : 'bg-white' }} border-b border-gray-300">
                                <td class="px-4 py-4 text-center text-lg font-medium border-r border-gray-300">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-4 text-lg text-gray-800 border-r border-gray-300 pl-10">
                                    {{ $user['name'] ?? '-' }}
                                </td>
                                <td class="px-4 py-4 text-center text-lg text-gray-800">
                                    {{ isset($user['date']) ? \Carbon\Carbon::parse($user['date'])->format('m/d/Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach

                        {{-- เติมแถวเปล่าให้สูงเท่ากัน --}}
                        @for($i = count($users); $i < 6; $i++)
                            <tr class="{{ $i % 2 == 0 ? 'bg-[#FFFBEB]' : 'bg-white' }} border-b border-gray-300 h-16">
                                <td class="border-r border-gray-300"></td>
                                <td class="border-r border-gray-300"></td>
                                <td></td>
                            </tr>
                        @endfor
                    @else
                        <tr>
                            <td colspan="3" class="py-10 text-center text-lg text-gray-500">
                                ไม่พบข้อมูล
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection