@extends('Layouts.MainLayout')
@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header Section --}}
        <div class="relative flex items-center justify-between mb-6">
            {{-- Back Button (Left) --}}
            <div class="flex-shrink-0">
                @if(isset($formId) && $formId)
                    <a href="{{ route('Form.subdashboard', $formId) }}"
                        class="px-6 py-2 border border-blue-300 rounded-lg hover:bg-gray-100 transition duration-300 bg-white font-semibold">
                        กลับ
                    </a>
                @else
                    <a href="{{ url()->previous() }}"
                        class="px-6 py-2 border border-blue-300 rounded-lg hover:bg-gray-100 transition duration-300 bg-white font-semibold">
                        กลับ
                    </a>
                @endif
            </div>

            {{-- Title (Center) --}}
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <h1 class="text-2xl font-bold text-gray-800">{{ isset($form) && $form ? ($form->Form_name ?? 'ชื่อแบบประเมิน') : 'ชื่อแบบประเมิน' }}</h1>
            </div>

            {{-- Share Button (Right) --}}
            <div class="flex-shrink-0">
                <button
                    class="flex items-center gap-2 px-6 py-2 border border-blue-300 rounded-lg text-gray-600 hover:bg-gray-100 transition duration-300 bg-white shadow-sm font-semibold">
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
        <div class="p-4 rounded-lg shadow-md mb-6 flex flex-col md:flex-row items-center justify-between gap-4" style="background-color: var(--color-third);">
            <div class="relative w-full md:w-2/3">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="searchInput"
                    class="block w-full pl-10 pr-3 py-2 border-none rounded-md leading-5 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-0 sm:text-sm"
                    placeholder="search">
            </div>

            <div class="w-full md:w-auto min-w-[150px]">
                <select id="sortSelect"
                    class="block w-full pl-3 pr-10 py-2 text-base border-none focus:outline-none focus:ring-0 sm:text-sm rounded-md text-gray-900 font-bold" style="background-color: var(--color-primary);">
                    <option value="order">ลำดับ</option>
                    <option value="date">วันที่ล่าสุด</option>
                    <option value="name">ชื่อ A-Z</option>
                </select>
            </div>
        </div>

        {{-- Data Table --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-300 overflow-hidden">
            <table class="w-full border-collapse">
                <thead style="background-color: var(--color-primary);">
                    <tr>
                        <th class="w-24 px-6 py-4 text-center text-lg font-bold text-gray-900">
                            ลำดับ
                        </th>
                        <th class="px-6 py-4 text-center text-lg font-bold text-gray-900">
                            รายชื่อผู้ทำแบบประเมิน
                        </th>
                        <th class="w-48 px-6 py-4 text-center text-lg font-bold text-gray-900">
                            วันที่ทำ
                        </th>
                    </tr>
                </thead>

                <tbody id="tableBody">
                    @forelse($responses as $index => $response)
                        @php
                            $responseTime = $response->Time ? \Carbon\Carbon::parse($response->Time)->setTimezone('Asia/Bangkok') : null;
                        @endphp
                        <tr class="border-b hover:bg-yellow-100" style="background-color: #FFF8DC;" data-name="{{ $response->display_name ?? '' }}" data-date="{{ $responseTime ? $responseTime->format('Y-m-d H:i') : '' }}">
                            <td class="px-6 py-4 text-center font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-center font-medium text-gray-900">{{ $response->display_name ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                {{ $responseTime ? $responseTime->locale('th')->translatedFormat('j F Y H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">
                                ยังไม่มีผู้ทำแบบประเมิน
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // ฟังก์ชันค้นหา
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            
            rows.forEach(row => {
                const name = row.dataset.name ? row.dataset.name.toLowerCase() : '';
                if (name.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // ฟังก์ชันเรียงลำดับ
        document.getElementById('sortSelect').addEventListener('change', function() {
            const sortType = this.value;
            const tbody = document.getElementById('tableBody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                if (sortType === 'name') {
                    const nameA = a.dataset.name || '';
                    const nameB = b.dataset.name || '';
                    return nameA.localeCompare(nameB);
                } else if (sortType === 'date') {
                    const dateA = a.dataset.date || '';
                    const dateB = b.dataset.date || '';
                    return dateB.localeCompare(dateA); // ล่าสุดก่อน
                }
                return 0; // ลำดับเดิม
            });
            
            // เรียงลำดับใหม่และอัพเดทเลขลำดับ
            rows.forEach((row, index) => {
                tbody.appendChild(row);
                const orderCell = row.querySelector('td:first-child');
                if (orderCell) orderCell.textContent = index + 1;
            });
        });
    </script>
@endsection