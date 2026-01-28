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

            {{-- Export raw data (moved into search/filter area) --}}
        </div>

        {{-- Search and Filter Section --}}
        <div class="p-3 rounded-lg shadow-md mb-6 flex flex-col md:flex-row items-center justify-between gap-4" style="background-color: var(--color-third);">
            <div class="relative w-full md:w-2/5">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <div class="flex items-center gap-3">
                    <input type="text" id="searchInput"
                        class="flex-1 pl-10 pr-3 py-2 border-none rounded-md leading-5 bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-0 sm:text-sm"
                        placeholder="search">
                    <a href="{{ route('Form.export', $form->Form_id ?? ($formId ?? '')) }}" target="_blank" rel="noopener"
                        class="flex items-center gap-2 px-4 py-2 border border-blue-300 rounded-lg text-gray-600 hover:bg-gray-100 transition duration-200 bg-white shadow-sm text-sm font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v12m0 0l4-4m-4 4-4-4M21 21H3" />
                        </svg>
                        ดาวโหลด
                    </a>
                </div>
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
        <div class="bg-white rounded-lg shadow-md border border-gray-300" style="max-height:450px; overflow-y:auto;">
            <table class="w-full border-collapse" >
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
                            @php
                                if ($responseTime) {
                                    $rt = $responseTime->copy()->locale('th');
                                    $dayMonth = $rt->translatedFormat('j F');
                                    $year = (int)$rt->format('Y') + 543;
                                    $time = $rt->format(' H:i');
                                    $thaiDatetime = $dayMonth . ' ' . $year . $time;
                                } else {
                                    $thaiDatetime = '-';
                                }
                            @endphp
                            <td class="px-6 py-4 text-center">{{ $thaiDatetime }}</td>
                            @if($hasFileUpload)
                                @php
                                    // Collect uploaded files: prefer `uploaded_file`, then scan `answers` JSON deeply
                                    $filesFound = [];
                                    if (!empty($response->uploaded_file)) {
                                        $filesFound[] = $response->uploaded_file;
                                    }

                                    $collectFiles = function ($val) use (&$collectFiles, &$filesFound) {
                                        if (is_string($val)) {
                                            $lower = strtolower($val);
                                            $exts = ['.csv', '.xlsx', '.xls', '.pdf', '.docx', '.doc', '.txt', '.zip'];
                                            foreach ($exts as $ext) {
                                                if (str_ends_with($lower, $ext)) {
                                                    $filesFound[] = $val;
                                                    return;
                                                }
                                            }
                                            if (str_contains($val, '/storage/') || preg_match('#https?://#', $val)) {
                                                $filesFound[] = $val;
                                                return;
                                            }
                                            return;
                                        }
                                        if (is_array($val)) {
                                            foreach ($val as $v) $collectFiles($v);
                                        }
                                    };

                                    if (!empty($response->answers) && count($response->answers) > 0) {
                                        foreach ($response->answers as $ansObj) {
                                            $ansText = $ansObj->Answer_text ?? null;
                                            if (!$ansText) continue;
                                            $decoded = json_decode($ansText, true);
                                            $collectFiles($decoded);
                                        }
                                    }

                                    // dedupe and normalize
                                    $filesFound = array_values(array_unique(array_filter($filesFound)));
                                @endphp
                                <td class="px-6 py-4 text-center">
                                    @if(!empty($filesFound))
                                        @php $modalId = 'folder-modal-' . ($response->Response_id ?? $index); @endphp
                                        <button type="button" class="open-folder-btn group inline-flex items-center justify-center p-2 bg-transparent border-0 rounded-md hover:bg-yellow-200 transition duration-150" data-modal="{{ $modalId }}" aria-label="Open files">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700 group-hover:text-gray-900 transition-colors duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h3l2 2h7a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                            </svg>
                                            @if(count($filesFound) > 1)
                                                <span class="ml-2 text-sm text-gray-600">{{ count($filesFound) }}</span>
                                            @endif
                                        </button>

                                        {{-- Modal (hidden) --}}
                                        <div id="{{ $modalId }}" class="hidden fixed inset-0 z-50 flex items-center justify-center">
                                            <div class="absolute inset-0 bg-black opacity-50"></div>
                                            <div class="relative bg-white rounded-lg shadow-lg max-w-lg w-full mx-4 p-4">
                                                <div class="flex items-center justify-between mb-3">
                                                    <h3 class="text-lg font-semibold">ไฟล์ที่อัพโหลด</h3>
                                                    <button type="button" class="close-folder-btn text-gray-600" data-modal-close="{{ $modalId }}">ปิด</button>
                                                </div>
                                                <div class="space-y-2">
                                                    @foreach($filesFound as $f)
                                                        @php
                                                            $href = $f;
                                                            if (!preg_match('#^https?://#', $f) && strpos($f, '/storage/') === false) {
                                                                $href = asset('storage/' . ltrim($f, '/'));
                                                            }
                                                            if (strpos($f, '/storage/') !== false && !preg_match('#^https?://#', $f)) {
                                                                // convert to absolute URL
                                                                $href = url($f);
                                                            }
                                                            $displayName = basename(parse_url($f, PHP_URL_PATH) ?: $f);
                                                        @endphp
                                                        <div class="flex items-center justify-between border p-2 rounded">
                                                            <div class="flex items-center gap-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h3l2 2h7a2 2 0 012 2v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                                                </svg>
                                                                <span class="text-sm text-gray-800">{{ $displayName }}</span>
                                                            </div>
                                                            <div>
                                                                <a href="{{ $href }}" target="_blank" rel="noopener" class="px-3 py-1 bg-transparent text-gray-800 border border-gray-200 rounded text-sm hover:bg-gray-100">เปิด/ดาวน์โหลด</a>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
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
                            <td colspan="{{ $hasFileUpload ? 4 : 3 }}" class="px-6 py-8 text-center text-gray-500">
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

        // Folder modal open/close handlers
        document.addEventListener('click', function (e) {
            const openBtn = e.target.closest('[data-modal]');
            if (openBtn) {
                const id = openBtn.getAttribute('data-modal');
                const modal = document.getElementById(id);
                if (modal) modal.classList.remove('hidden');
                return;
            }

            const closeBtn = e.target.closest('[data-modal-close]');
            if (closeBtn) {
                const id = closeBtn.getAttribute('data-modal-close');
                const modal = document.getElementById(id);
                if (modal) modal.classList.add('hidden');
                return;
            }

            // click outside modal content closes it
            if (e.target.classList && e.target.classList.contains('fixed') && e.target.classList.contains('inset-0')) {
                // assume this is overlay container; hide it
                e.target.classList.add('hidden');
            }
        });
    </script>
@endsection