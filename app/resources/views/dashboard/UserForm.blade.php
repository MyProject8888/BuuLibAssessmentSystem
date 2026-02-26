@extends('Layouts.MainLayout')
@section('content')
    <div class="container mx-auto px-4 py-8">
        @php
            // Detect whether this form includes a File Upload question type
            $hasFileUpload = false;
            // Collect titles (labels) of file-upload question(s)
            $fileQuestionTitles = [];
            $scanElementsForFile = function ($els) use (&$scanElementsForFile, &$hasFileUpload, &$fileQuestionTitles) {
                if (!is_array($els)) return;
                foreach ($els as $el) {
                    $e = is_array($el) ? $el : (array) $el;
                    $type = strtolower(trim((string)($e['type'] ?? $e['Type'] ?? '')));
                    if ($type === 'file' || str_contains($type, 'file') || str_contains($type, 'upload')) {
                        $hasFileUpload = true;
                        // Try to capture a human-friendly title/label for this question
                        $title = $e['title'] ?? $e['label'] ?? $e['text'] ?? null;
                        if ($title) $fileQuestionTitles[] = $title;
                        // continue scanning children if present (some builders nest elements)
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
            // dedupe titles
            $fileQuestionTitles = array_values(array_unique($fileQuestionTitles));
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
                    @if(isset($shouldRevealNames) && $shouldRevealNames)
                        <a href="{{ route('Form.export', $form->Form_id ?? ($formId ?? '')) }}" target="_blank" rel="noopener"
                            class="flex items-center gap-2 px-4 py-2 border border-blue-300 rounded-lg text-gray-600 hover:bg-gray-100 transition duration-200 bg-white shadow-sm text-sm font-semibold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v12m0 0l4-4m-4 4-4-4M21 21H3" />
                            </svg>
                            ดาวโหลด
                        </a>
                    @else
                        <button type="button" disabled
                            class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-gray-400 bg-gray-100 shadow-sm text-sm font-semibold cursor-not-allowed"
                            title="ต้องมีผู้ทำแบบประเมินอย่างน้อย 5 คนขึ้นไปจึงจะดาวน์โหลดข้อมูลได้">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v12m0 0l4-4m-4 4-4-4M21 21H3" />
                            </svg>
                            ดาวโหลด
                        </button>
                    @endif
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
                                    // Collect uploaded files as flat array
                                    $filesFound = [];

                                    $collectFiles = function ($val) use (&$collectFiles, &$filesFound) {
                                        if (is_string($val)) {
                                            $lower = strtolower($val);
                                            $exts = ['.csv', '.xlsx', '.xls', '.pdf', '.docx', '.doc', '.txt', '.zip', '.png', '.jpg', '.jpeg', '.gif', '.webp', '.svg'];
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
                                            foreach ($val as $v) {
                                                $collectFiles($v);
                                            }
                                        }
                                    };

                                    // prefer explicit uploaded_file field
                                    if (!empty($response->uploaded_file)) {
                                        $filesFound[] = $response->uploaded_file;
                                    }

                                    if (!empty($response->answers) && count($response->answers) > 0) {
                                        foreach ($response->answers as $ansObj) {
                                            $ansText = $ansObj->Answer_text ?? null;
                                            if ($ansText) {
                                                $decoded = json_decode($ansText, true);
                                                if ($decoded !== null) {
                                                    $collectFiles($decoded);
                                                } else {
                                                    $collectFiles($ansText);
                                                }
                                            }
                                        }
                                    }

                                    // dedupe files
                                    $filesFound = array_values(array_unique(array_filter($filesFound)));

                                    // Map files to question titles (pair by index)
                                    $filesByQuestion = [];
                                    foreach ($filesFound as $idx => $f) {
                                        // Use question title from $fileQuestionTitles if available at same index
                                        $qTitle = $fileQuestionTitles[$idx] ?? null;
                                        if (!$qTitle) {
                                            // fallback: use generic label with number if multiple titles exist
                                            $qTitle = count($fileQuestionTitles) > 0 ? ($fileQuestionTitles[0] ?? 'ไฟล์') : 'ไฟล์';
                                        }
                                        if (!isset($filesByQuestion[$qTitle])) {
                                            $filesByQuestion[$qTitle] = [];
                                        }
                                        $filesByQuestion[$qTitle][] = $f;
                                    }
                                @endphp
                                <td class="px-6 py-4 text-center">
                                    @if(!empty($filesByQuestion))
                                        @php $modalId = 'folder-modal-' . ($response->Response_id ?? $index); @endphp
                                        <button type="button" class="open-folder-btn group inline-flex items-center justify-center p-3 bg-gradient-to-br from-blue-50 to-indigo-100 border border-blue-200 rounded-xl hover:from-blue-100 hover:to-indigo-200 hover:border-blue-300 hover:shadow-md transition-all duration-200" data-modal="{{ $modalId }}" aria-label="Open files">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 group-hover:text-blue-700 transition-colors duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                        </button>

                                        {{-- Modal (hidden) --}}
                                        <div id="{{ $modalId }}" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
                                            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
                                            <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden animate-modal-in">
                                                {{-- Modal Header --}}
                                                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex items-center gap-3">
                                                            <div class="p-2 bg-white/20 rounded-lg">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                                                </svg>
                                                            </div>
                                                            <h3 class="text-lg font-semibold text-black">ไฟล์ที่อัพโหลด</h3>
                                                        </div>
                                                        <button type="button" class="close-folder-btn p-2 bg-black/20 hover:bg-black/40 rounded-full transition-all duration-200 hover:rotate-90" data-modal-close="{{ $modalId }}" title="ปิด">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>

                                                {{-- Modal Body --}}
                                                <div class="p-4 max-h-[45vh] overflow-y-auto modal-scroll">
                                                    <div class="space-y-6">
                                                        @foreach($filesByQuestion as $qTitle => $files)
                                                            <div class="file-group">
                                                                {{-- Question Title Header --}}
                                                                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-gray-200">
                                                                    <div class="w-1 h-5 bg-gradient-to-b from-blue-500 to-indigo-500 rounded-full"></div>
                                                                    <h4 class="text-sm font-semibold text-gray-800">{{ $qTitle }}</h4>
                                                                    <span class="ml-auto text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">{{ count($files) }} ไฟล์</span>
                                                                </div>

                                                                {{-- Files List --}}
                                                                <div class="space-y-2">
                                                                    @foreach($files as $f)
                                                                        @php
                                                                            $href = $f;
                                                                            if (!preg_match('#^https?://#', $f) && strpos($f, '/storage/') === false) {
                                                                                $href = asset('storage/' . ltrim($f, '/'));
                                                                            }
                                                                            if (strpos($f, '/storage/') !== false && !preg_match('#^https?://#', $f)) {
                                                                                $href = url($f);
                                                                            }
                                                                            $displayName = basename(parse_url($f, PHP_URL_PATH) ?: $f);
                                                                            $ext = strtolower(pathinfo($displayName, PATHINFO_EXTENSION));
                                                                            $isImage = in_array($ext, ['png','jpg','jpeg','gif','webp','svg']);
                                                                        @endphp
                                                                        <div class="file-item group flex items-center gap-3 p-3 bg-gray-50 hover:bg-blue-50 rounded-xl border border-gray-200 hover:border-blue-300 transition-all duration-200">
                                                                            {{-- File Icon --}}
                                                                            <div class="flex-shrink-0 w-10 h-10 flex items-center justify-center rounded-lg {{ $isImage ? 'bg-purple-100' : 'bg-blue-100' }}">
                                                                                @if($isImage)
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                                    </svg>
                                                                                @else
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                                                    </svg>
                                                                                @endif
                                                                            </div>

                                                                            {{-- File Name --}}
                                                                            <div class="flex-1 min-w-0">
                                                                                <p class="text-sm font-medium text-gray-800 truncate" title="{{ $displayName }}">{{ $displayName }}</p>
                                                                                <p class="text-xs text-gray-500 uppercase">{{ $ext ?: 'file' }}</p>
                                                                            </div>

                                                                            {{-- Download Button --}}
                                                                            <a href="{{ $href }}" data-href="{{ $href }}" class="download-file-link flex-shrink-0 inline-flex items-center gap-2 px-3 py-1.5 bg-gray-900 hover:bg-black text-white text-xs font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200" rel="noopener">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                                                </svg>
                                                                                ดาวน์โหลด
                                                                            </a>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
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

    <style>
        @keyframes modal-in {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-10px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        .animate-modal-in {
            animation: modal-in 0.2s ease-out forwards;
        }
        .file-item:hover .download-file-link {
            transform: translateX(2px);
        }
        
        /* Custom scrollbar for modal */
        .modal-scroll {
            scrollbar-width: thin;
            scrollbar-color: #94a3b8 #f1f5f9;
        }
        .modal-scroll::-webkit-scrollbar {
            width: 8px;
        }
        .modal-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .modal-scroll::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6366f1 0%, #3b82f6 100%);
            border-radius: 4px;
        }
        .modal-scroll::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #4f46e5 0%, #2563eb 100%);
        }
    </style>

    {{-- Loading Overlay --}}
    @include('Loading')

    <script>
        // Show loading immediately
        (function() {
            var overlay = document.getElementById('loading-overlay');
            if (overlay) overlay.classList.remove('hidden');
        })();
        
        // Hide loading when page is ready
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof hideLoading === 'function') {
                hideLoading();
            }
        });
        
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

        // Download handler: open file in new tab and trigger download
        document.addEventListener('click', function (e) {
            const dl = e.target.closest('.download-file-link');
            if (!dl) return;
            e.preventDefault();
            const href = dl.getAttribute('data-href') || dl.getAttribute('href');
            if (!href) return;
            
            // Open in new tab to show the file
            const newTab = window.open(href, '_blank');
            
            // Also trigger download programmatically
            setTimeout(function() {
                try {
                    const a = document.createElement('a');
                    a.href = href;
                    a.download = href.split('/').pop().split('?')[0] || 'download';
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                } catch (err) {
                    // fallback: user can save from the opened tab
                }
            }, 100);
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="folder-modal-"]:not(.hidden)').forEach(function(modal) {
                    modal.classList.add('hidden');
                });
            }
        });
    </script>
@endsection