@extends('Layouts.MainLayout')
@section('content')
    <div class="container mx-auto px-4 py-8">
        @php
            // Detect whether this form includes a File Upload question type
            $hasFileUpload = false;
            $scanElementsForFile = function ($els) use (&$scanElementsForFile, &$hasFileUpload) {
                if (!is_array($els)) return;
                foreach ($els as $el) {
                    $e = is_array($el) ? $el : (array) $el;
                    $type = strtolower(trim((string)($e['type'] ?? $e['Type'] ?? '')));
                    if ($type === 'file' || str_contains($type, 'file') || str_contains($type, 'upload')) {
                        $hasFileUpload = true;
                        return;
                    }
                    if (!empty($e['templateElements'])) $scanElementsForFile($e['templateElements']);
                    if (!empty($e['elements'])) $scanElementsForFile($e['elements']);
                }
            };

            if (!empty($form) && !empty($form->Form_json)) {
                $json = $form->Form_json;
                if (!empty($json['pages']) && is_array($json['pages'])) {
                    foreach ($json['pages'] as $p) {
                        $els = $p['elements'] ?? $p['Elements'] ?? [];
                        $scanElementsForFile($els);
                        if ($hasFileUpload) break;
                    }
                } else {
                    $els = $json['elements'] ?? [];
                    $scanElementsForFile($els);
                }
            }
        @endphp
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

            {{-- Export raw data (Right) --}}
            <div class="flex-shrink-0">
                <a href="{{ route('Form.export', $form->Form_id ?? ($formId ?? '')) }}" target="_blank" rel="noopener"
                    class="flex items-center gap-2 px-6 py-2 border border-blue-300 rounded-lg text-gray-600 hover:bg-gray-100 transition duration-300 bg-white shadow-sm font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v12m0 0l4-4m-4 4-4-4M21 21H3" />
                    </svg>
                    ดาวโหลดข้อมูล
                </a>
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
                        <th class="w-24 px-6 py-4 text-center text-lg font-bold text-gray-900">ลำดับ</th>
                        <th class="px-6 py-4 text-center text-lg font-bold text-gray-900">รายชื่อผู้ทำแบบประเมิน</th>
                        <th class="w-48 px-6 py-4 text-center text-lg font-bold text-gray-900">วันที่ทำ</th>
                        @if($hasFileUpload)
                            <th class="w-48 px-6 py-4 text-center text-lg font-bold text-gray-900">ไฟล์</th>
                        @endif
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
                            <td class="px-6 py-4 text-center">{{ $responseTime ? $responseTime->locale('th')->translatedFormat('j F Y H:i') : '-' }}</td>
                            @if($hasFileUpload)
                                @php
                                    // Try to find uploaded file: prefer explicit uploaded_file, then scan answers JSON
                                    $fileFound = null;
                                    if (!empty($response->uploaded_file)) {
                                        $fileFound = $response->uploaded_file;
                                    } else {
                                        if (!empty($response->answers) && count($response->answers) > 0) {
                                            foreach ($response->answers as $ansObj) {
                                                $ansText = $ansObj->Answer_text ?? null;
                                                if (!$ansText) continue;
                                                $decoded = json_decode($ansText, true);
                                                $searchForFile = function ($val) use (&$searchForFile) {
                                                    if (is_string($val)) {
                                                        $lower = strtolower($val);
                                                        $exts = ['.csv', '.xlsx', '.xls', '.pdf', '.docx', '.doc', '.txt', '.zip'];
                                                        foreach ($exts as $ext) {
                                                            if (str_ends_with($lower, $ext)) return $val;
                                                        }
                                                        if (str_contains($val, '/storage/') || preg_match('#https?://#', $val)) return $val;
                                                        return null;
                                                    }
                                                    if (is_array($val)) {
                                                        foreach ($val as $v) {
                                                            $r = $searchForFile($v);
                                                            if ($r) return $r;
                                                        }
                                                    }
                                                    return null;
                                                };
                                                $fileFound = $searchForFile($decoded);
                                                if ($fileFound) break;
                                            }
                                        }
                                    }
                                @endphp
                                <td class="px-6 py-4 text-center">
                                    @if($fileFound)
                                        @php $displayName = basename(parse_url($fileFound, PHP_URL_PATH) ?: $fileFound); @endphp
                                        <div class="flex flex-col items-center gap-2">
                                            <div class="flex items-center gap-2 text-gray-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h3l2 2h7a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                                </svg>
                                                <span class="text-sm">{{ $displayName }}</span>
                                            </div>
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            @endif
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