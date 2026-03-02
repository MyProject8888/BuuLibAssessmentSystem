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

            {{-- Random Picker Button (Right) --}}
            <div class="flex-shrink-0">
                <button type="button" id="openRandomPicker"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 font-bold text-sm"
                    style="background: var(--color-third); color: #fff; box-shadow: 0 4px 14px rgba(31,96,227,0.35);">
                    <span style="font-size: 1.2rem; line-height: 1;">🎲</span>
                    สุ่มรายชื่อ
                </button>
            </div>
        </div>

        {{-- ==================== RANDOM PICKER MODAL ==================== --}}
        <div id="randomPickerModal" class="hidden fixed inset-0 flex items-center justify-center p-4" style="z-index: 99999;">
            <div class="absolute inset-0 random-picker-backdrop" id="randomPickerOverlay"></div>
            <div class="relative w-full mx-4 overflow-hidden animate-modal-in" style="background: #ffffff; z-index: 1; border-radius: 28px; max-width: 440px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 25px 60px rgba(0,0,0,0.3), 0 0 0 1px rgba(0,0,0,0.05);">

                {{-- Modal Header with system blue --}}
                <div class="px-8 py-5" style="background: linear-gradient(135deg, var(--color-third) 0%, #3575ed 100%);">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">&#127942;</span>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-xl font-bold text-white">สุ่มรายชื่อรับรางวัล</h3>
                            <p class="text-sm" style="color: rgba(255,255,255,0.7);" id="randomPickerSubtitle">เลือกจำนวนและกดสุ่ม!</p>
                        </div>
                        {{-- Close button (inline with header) --}}
                        <button type="button" id="closeRandomPicker" class="flex-shrink-0 p-2.5 rounded-full transition-all duration-200 hover:rotate-90" style="background: rgba(255,255,255,0.25); border: 2px solid rgba(255,255,255,0.4);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Modal Body (scrollable) --}}
                <div class="px-8 py-6 overflow-y-auto modal-scroll" style="flex: 1; min-height: 0;">
                    {{-- Winner count selector --}}
                    <div class="mb-6">
                        <label class="block text-xs font-semibold mb-3 tracking-wide" style="color: var(--color-gray-dark); text-transform: uppercase; letter-spacing: 0.08em;">จำนวนผู้โชคดี</label>
                        <div class="flex gap-2.5 flex-wrap">
                            <button type="button" class="winner-count-btn active" data-count="1">1 คน</button>
                            <button type="button" class="winner-count-btn" data-count="3">3 คน</button>
                            <button type="button" class="winner-count-btn" data-count="5">5 คน</button>
                            <div class="flex items-center gap-1.5">
                                <input type="number" id="customWinnerCount" min="1" max="100" placeholder="อื่นๆ"
                                    class="custom-winner-input" />
                                <span class="text-xs" style="color: var(--color-gray-dark);">คน</span>
                            </div>
                        </div>
                    </div>

                    {{-- Exclude previous winners checkbox --}}
                    <div class="mb-6 flex items-center gap-2.5 px-4 py-3 rounded-xl" style="background: var(--color-gray-light); border: 1px solid #e5e7eb;">
                        <input type="checkbox" id="excludePrevWinners" checked class="w-4 h-4 rounded" style="accent-color: var(--color-third);">
                        <label for="excludePrevWinners" class="text-sm" style="color: var(--color-gray-dark);">ไม่ซ้ำกับผู้ที่ถูกสุ่มไปแล้ว</label>
                    </div>

                    {{-- Shuffle display area --}}
                    <div id="shuffleDisplay" class="relative mb-6 rounded-2xl" style="background: linear-gradient(135deg, #FFF8DC 0%, #fff5c3 100%); border: 2px dashed var(--color-primary); min-height: 150px;">
                        <div id="shuffleIdle" class="flex items-center justify-center text-center py-8" style="min-height: 150px;">
                            <div>
                                <div class="text-5xl mb-3" style="filter: drop-shadow(0 4px 12px rgba(255,187,0,0.3));">&#127922;</div>
                                <p class="text-sm" style="color: var(--color-gray-dark);">กดปุ่มด้านล่างเพื่อเริ่มสุ่ม</p>
                            </div>
                        </div>
                        <div id="shuffleRunning" class="hidden flex items-center justify-center text-center py-4 w-full" style="min-height: 150px;">
                            <div id="shuffleNameDisplay" class="text-3xl font-black truncate px-6 transition-all" style="color: var(--color-third); text-shadow: 0 0 20px rgba(31,96,227,0.3);"></div>
                        </div>
                        <div id="shuffleResult" class="hidden w-full py-3 px-3 overflow-y-auto modal-scroll" style="max-height: 300px;">
                            {{-- Winners will be injected here --}}
                        </div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="flex gap-3 mt-2">
                        <button type="button" id="startRandomBtn"
                            class="flex-1 py-4 font-bold shadow-lg transition-all duration-300 transform hover:scale-[1.02] text-lg text-white"
                            style="background: linear-gradient(135deg, var(--color-primary), #e5a800); box-shadow: 0 8px 25px rgba(255,187,0,0.35); border-radius: 16px;">
                            &#127922; เริ่มสุ่ม!
                        </button>
                        <button type="button" id="resetRandomBtn"
                            class="hidden px-5 py-4 font-semibold transition-all duration-200"
                            style="background: var(--color-gray-light); color: var(--color-gray-dark); border: 1px solid #e5e7eb; border-radius: 16px;">
                            สุ่มใหม่
                        </button>
                    </div>

                    {{-- Previous winners section --}}
                    <div id="prevWinnersSection" class="hidden mt-6 pt-5" style="border-top: 1px solid #e5e7eb;">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-semibold flex items-center gap-2 tracking-wide" style="color: var(--color-gray-dark); text-transform: uppercase; letter-spacing: 0.08em;">
                                &#11088; ผู้โชคดีทั้งหมด <span id="prevWinnersCount" class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold rounded-full" style="background: var(--color-primary); color: #fff; min-width: 22px;">0</span>
                            </h4>
                            <button type="button" id="clearWinnersBtn" class="text-xs transition-colors px-2 py-1 rounded-md" style="color: var(--color-danger); background: rgba(239,68,68,0.08);">ล้างทั้งหมด</button>
                        </div>
                        <div id="prevWinnersList" class="max-h-[200px] overflow-y-auto modal-scroll"></div>
                    </div>
                </div>
            </div>

            {{-- Confetti canvas --}}
            <canvas id="confettiCanvas" class="pointer-events-none absolute inset-0 w-full h-full" style="z-index:9999;"></canvas>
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

        /* ===== Random Picker Styles ===== */
        .random-picker-backdrop {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .winner-count-btn {
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #e5e7eb;
            color: var(--color-gray-dark);
            background: white;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .winner-count-btn:hover {
            border-color: var(--color-primary);
            color: #b8860b;
            background: #FFF8DC;
        }
        .winner-count-btn.active {
            border-color: var(--color-primary);
            background: linear-gradient(135deg, var(--color-primary), #e5a800);
            color: white;
            box-shadow: 0 4px 15px rgba(255,187,0,0.3);
        }

        .custom-winner-input {
            width: 70px;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            border: 1px solid #e5e7eb;
            background: white;
            color: #333;
            outline: none;
            transition: all 0.2s ease;
        }
        .custom-winner-input::placeholder {
            color: #aaa;
        }
        .custom-winner-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 2px rgba(255,187,0,0.15);
        }

        /* Scrollbar for dark modal */
        .modal-scroll-dark {
            scrollbar-width: thin;
            scrollbar-color: #ddd transparent;
        }
        .modal-scroll-dark::-webkit-scrollbar {
            width: 6px;
        }
        .modal-scroll-dark::-webkit-scrollbar-track {
            background: transparent;
        }
        .modal-scroll-dark::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }
        .modal-scroll-dark::-webkit-scrollbar-thumb:hover {
            background: #aaa;
        }

        @keyframes shuffle-bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }
        .shuffle-animating #shuffleNameDisplay {
            animation: shuffle-bounce 0.15s ease-in-out infinite;
        }

        @keyframes winner-pop {
            0% { opacity: 0; transform: scale(0.3) translateY(20px); }
            60% { transform: scale(1.1) translateY(-4px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .winner-card-enter {
            animation: winner-pop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .winner-card {
            background: linear-gradient(135deg, #FFF8DC 0%, #fff5c3 100%);
            border: 1px solid var(--color-primary);
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .winner-card .winner-rank {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--color-primary), #e5a800);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(255,187,0,0.3);
        }
        .winner-card .winner-name {
            font-weight: 700;
            font-size: 17px;
            color: var(--color-third);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Compact mode for many winners */
        .winner-card.compact {
            padding: 8px 12px;
            border-radius: 10px;
            gap: 10px;
        }
        .winner-card.compact .winner-rank {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }
        .winner-card.compact .winner-name {
            font-size: 14px;
        }

        /* Badge style for 6+ winners (rank 4+) */
        .winner-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: white;
            border: 1px solid var(--color-primary);
            border-radius: 20px;
            font-size: 13px;
            max-width: 170px;
            transition: all 0.15s ease;
        }
        .winner-badge:hover {
            background: #FFF8DC;
            box-shadow: 0 2px 8px rgba(255,187,0,0.2);
        }
        .winner-badge-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: var(--color-primary);
            border-radius: 50%;
            color: white;
            font-weight: 700;
            font-size: 10px;
            flex-shrink: 0;
        }
        .winner-badge-name {
            font-weight: 600;
            color: #333;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .prev-winner-badge {
            display: inline-block;
            padding: 6px 14px;
            background: #FFF8DC;
            border: 1px solid #fde68a;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: all 0.15s ease;
        }
        .prev-winner-badge:hover {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
        }

        .prev-winner-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            background: #FFF8DC;
            border: 1px solid #fde68a;
            border-radius: 10px;
            font-size: 14px;
        }
        .prev-winner-item .pw-rank {
            width: 22px;
            height: 22px;
            background: var(--color-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 10px;
            flex-shrink: 0;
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
                document.getElementById('randomPickerModal').classList.add('hidden');
            }
        });

        // ==================== RANDOM NAME PICKER ====================
        (function() {
            const modal        = document.getElementById('randomPickerModal');
            const overlay      = document.getElementById('randomPickerOverlay');
            const openBtn      = document.getElementById('openRandomPicker');
            const closeBtn     = document.getElementById('closeRandomPicker');
            const startBtn     = document.getElementById('startRandomBtn');
            const resetBtn     = document.getElementById('resetRandomBtn');
            const shuffleDisp  = document.getElementById('shuffleDisplay');
            const idleView     = document.getElementById('shuffleIdle');
            const runningView  = document.getElementById('shuffleRunning');
            const resultView   = document.getElementById('shuffleResult');
            const nameDisp     = document.getElementById('shuffleNameDisplay');
            const subtitle     = document.getElementById('randomPickerSubtitle');
            const prevSection  = document.getElementById('prevWinnersSection');
            const prevList     = document.getElementById('prevWinnersList');
            const clearBtn     = document.getElementById('clearWinnersBtn');
            const excludeCheck = document.getElementById('excludePrevWinners');
            const customInput  = document.getElementById('customWinnerCount');
            const countBtns    = document.querySelectorAll('.winner-count-btn');
            const canvas       = document.getElementById('confettiCanvas');

            // Gather all respondent names from table
            const allNames = [];
            document.querySelectorAll('#tableBody tr[data-name]').forEach(function(row) {
                const n = row.dataset.name;
                if (n && n.trim() !== '' && n !== '-') allNames.push(n.trim());
            });

            let winnerCount = 1;
            let allPrevWinners = [];  // flat list of all previous winners
            let prevRounds = [];      // array of arrays, each is a round's winners
            let isRunning = false;

            // Count selector
            countBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    countBtns.forEach(function(b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    winnerCount = parseInt(btn.dataset.count);
                    customInput.value = '';
                });
            });
            customInput.addEventListener('input', function() {
                const v = parseInt(customInput.value);
                if (v > 0) {
                    countBtns.forEach(function(b) { b.classList.remove('active'); });
                    winnerCount = v;
                }
            });

            // Open / close modal
            openBtn.addEventListener('click', function() {
                if (allNames.length === 0) {
                    alert('ยังไม่มีรายชื่อผู้ทำแบบประเมิน');
                    return;
                }
                modal.classList.remove('hidden');
                subtitle.textContent = 'ผู้ทำแบบประเมินทั้งหมด ' + allNames.length + ' คน';
                resizeCanvas();
            });
            closeBtn.addEventListener('click', function() { modal.classList.add('hidden'); });
            overlay.addEventListener('click', function() { modal.classList.add('hidden'); });

            // Reset view
            function resetView() {
                idleView.classList.remove('hidden');
                runningView.classList.add('hidden');
                resultView.classList.add('hidden');
                resetBtn.classList.add('hidden');
                startBtn.classList.remove('hidden');
                shuffleDisp.classList.remove('shuffle-animating');
                startBtn.disabled = false;
                startBtn.textContent = '\u{1F3B2} เริ่มสุ่ม!';
            }
            resetBtn.addEventListener('click', resetView);

            // Confetti
            function resizeCanvas() {
                canvas.width = modal.offsetWidth;
                canvas.height = modal.offsetHeight;
            }
            window.addEventListener('resize', function() {
                if (!modal.classList.contains('hidden')) resizeCanvas();
            });

            function launchConfetti() {
                const ctx = canvas.getContext('2d');
                resizeCanvas();
                const W = canvas.width, H = canvas.height;
                const pieces = [];
                const colors = ['#f59e0b','#ef4444','#3b82f6','#10b981','#8b5cf6','#ec4899','#f97316','#14b8a6'];
                for (let i = 0; i < 120; i++) {
                    pieces.push({
                        x: W / 2 + (Math.random() - 0.5) * 60,
                        y: H * 0.4,
                        vx: (Math.random() - 0.5) * 12,
                        vy: -Math.random() * 14 - 4,
                        w: Math.random() * 10 + 4,
                        h: Math.random() * 6 + 3,
                        color: colors[Math.floor(Math.random() * colors.length)],
                        rotation: Math.random() * 360,
                        rotSpeed: (Math.random() - 0.5) * 15,
                        gravity: 0.25 + Math.random() * 0.15,
                        opacity: 1
                    });
                }
                let frame = 0;
                function draw() {
                    ctx.clearRect(0, 0, W, H);
                    let alive = false;
                    pieces.forEach(function(p) {
                        p.vy += p.gravity;
                        p.x += p.vx;
                        p.y += p.vy;
                        p.rotation += p.rotSpeed;
                        p.vx *= 0.99;
                        if (frame > 40) p.opacity -= 0.015;
                        if (p.opacity <= 0) return;
                        alive = true;
                        ctx.save();
                        ctx.globalAlpha = Math.max(0, p.opacity);
                        ctx.translate(p.x, p.y);
                        ctx.rotate(p.rotation * Math.PI / 180);
                        ctx.fillStyle = p.color;
                        ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                        ctx.restore();
                    });
                    frame++;
                    if (alive && frame < 200) requestAnimationFrame(draw);
                    else ctx.clearRect(0, 0, W, H);
                }
                requestAnimationFrame(draw);
            }

            // Main random logic
            startBtn.addEventListener('click', function() {
                if (isRunning) return;

                let pool = allNames.slice();
                if (excludeCheck.checked && allPrevWinners.length > 0) {
                    pool = pool.filter(function(n) { return allPrevWinners.indexOf(n) === -1; });
                }

                const pickCount = Math.min(winnerCount, pool.length);
                if (pickCount === 0) {
                    alert('ไม่มีรายชื่อที่สามารถสุ่มได้ (อาจถูกสุ่มไปหมดแล้ว)');
                    return;
                }

                isRunning = true;
                startBtn.disabled = true;

                // Show running state
                idleView.classList.add('hidden');
                resultView.classList.add('hidden');
                runningView.classList.remove('hidden');
                shuffleDisp.classList.add('shuffle-animating');

                // Pick winners using Fisher-Yates partial shuffle
                const shuffled = pool.slice();
                for (let i = shuffled.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    var tmp = shuffled[i]; shuffled[i] = shuffled[j]; shuffled[j] = tmp;
                }
                const winners = shuffled.slice(0, pickCount);

                // Animate: cycle through names quickly then slow down
                const totalDuration = 2500; // ms
                const startTime = performance.now();
                let lastSwap = 0;

                function animateNames(now) {
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / totalDuration, 1);
                    // Interval gets longer as we approach the end
                    const interval = 40 + Math.pow(progress, 3) * 300;

                    if (now - lastSwap > interval) {
                        const randomIdx = Math.floor(Math.random() * pool.length);
                        nameDisp.textContent = pool[randomIdx];
                        lastSwap = now;
                    }

                    if (progress < 1) {
                        requestAnimationFrame(animateNames);
                    } else {
                        // Show final result
                        showWinners(winners);
                    }
                }
                requestAnimationFrame(animateNames);
            });

            function showWinners(winners) {
                isRunning = false;
                shuffleDisp.classList.remove('shuffle-animating');
                runningView.classList.add('hidden');
                resultView.classList.remove('hidden');
                resultView.innerHTML = '';
                startBtn.classList.add('hidden');
                resetBtn.classList.remove('hidden');

                // Decide layout: cards for <=5, compact grid for 6+
                const isMany = winners.length >= 6;

                if (isMany) {
                    // Grid layout: top 3 as highlight cards, rest as badges
                    var topWinners = winners.slice(0, 3);
                    var restWinners = winners.slice(3);

                    // Top 3 section
                    var topSection = document.createElement('div');
                    topSection.className = 'space-y-2 mb-3';
                    topWinners.forEach(function(name, idx) {
                        var card = document.createElement('div');
                        card.className = 'winner-card compact winner-card-enter';
                        card.style.animationDelay = (idx * 0.1) + 's';
                        card.style.opacity = '0';

                        var rank = document.createElement('div');
                        rank.className = 'winner-rank';
                        rank.textContent = (idx + 1);

                        var nameEl = document.createElement('div');
                        nameEl.className = 'winner-name';
                        nameEl.textContent = name;
                        nameEl.title = name;

                        var trophy = document.createElement('div');
                        trophy.className = 'ml-auto text-lg flex-shrink-0';
                        trophy.textContent = idx === 0 ? '\u{1F3C6}' : '\u{2B50}';

                        card.appendChild(rank);
                        card.appendChild(nameEl);
                        card.appendChild(trophy);
                        topSection.appendChild(card);
                    });
                    resultView.appendChild(topSection);

                    // Separator
                    var sep = document.createElement('div');
                    sep.className = 'flex items-center gap-2 my-2';
                    sep.innerHTML = '<div style="height:1px;flex:1;background:rgba(0,0,0,0.1);"></div>' +
                        '<span class="text-xs font-semibold" style="color:var(--color-gray-dark);">\u0e25\u0e33\u0e14\u0e31\u0e1a\u0e17\u0e35\u0e48 4-' + winners.length + '</span>' +
                        '<div style="height:1px;flex:1;background:rgba(0,0,0,0.1);"></div>';
                    resultView.appendChild(sep);

                    // Rest as numbered badges in a wrap grid
                    var badgeGrid = document.createElement('div');
                    badgeGrid.className = 'flex flex-wrap gap-1.5';
                    restWinners.forEach(function(name, idx) {
                        var badge = document.createElement('div');
                        badge.className = 'winner-badge winner-card-enter';
                        badge.style.animationDelay = Math.min((idx + 3) * 0.06, 1.2) + 's';
                        badge.style.opacity = '0';
                        badge.title = name;

                        var num = document.createElement('span');
                        num.className = 'winner-badge-num';
                        num.textContent = (idx + 4);

                        var nameSpan = document.createElement('span');
                        nameSpan.className = 'winner-badge-name';
                        nameSpan.textContent = name;

                        badge.appendChild(num);
                        badge.appendChild(nameSpan);
                        badgeGrid.appendChild(badge);
                    });
                    resultView.appendChild(badgeGrid);

                } else {
                    // Standard card layout for <=5
                    var container = document.createElement('div');
                    container.className = 'space-y-2';

                    var isCompact = winners.length > 3;

                    winners.forEach(function(name, idx) {
                        var card = document.createElement('div');
                        card.className = 'winner-card winner-card-enter' + (isCompact ? ' compact' : '');
                        card.style.animationDelay = (idx * 0.12) + 's';
                        card.style.opacity = '0';

                        var rank = document.createElement('div');
                        rank.className = 'winner-rank';
                        rank.textContent = (idx + 1);

                        var nameEl = document.createElement('div');
                        nameEl.className = 'winner-name';
                        nameEl.textContent = name;
                        nameEl.title = name;

                        var trophy = document.createElement('div');
                        trophy.className = 'ml-auto text-lg flex-shrink-0';
                        trophy.textContent = idx === 0 ? '\u{1F3C6}' : (idx < 3 ? '\u{2B50}' : '\u{2728}');

                        card.appendChild(rank);
                        card.appendChild(nameEl);
                        card.appendChild(trophy);
                        container.appendChild(card);
                    });

                    resultView.appendChild(container);
                }

                // Fire confetti
                setTimeout(launchConfetti, 200);

                // Add to history (track per round)
                prevRounds.push(winners.slice());
                winners.forEach(function(name) {
                    if (allPrevWinners.indexOf(name) === -1) allPrevWinners.push(name);
                });
                renderPrevWinners();
            }

            function renderPrevWinners() {
                if (allPrevWinners.length === 0) {
                    prevSection.classList.add('hidden');
                    return;
                }
                prevSection.classList.remove('hidden');
                document.getElementById('prevWinnersCount').textContent = allPrevWinners.length;
                prevList.innerHTML = '';

                // Group by rounds
                var roundsData = [];
                prevRounds.forEach(function(round, rIdx) {
                    roundsData.push({ round: rIdx + 1, names: round });
                });

                if (roundsData.length > 0) {
                    roundsData.forEach(function(rd) {
                        // Round header
                        var roundHeader = document.createElement('div');
                        roundHeader.className = 'flex items-center gap-2 mb-2' + (rd.round > 1 ? ' mt-3' : '');
                        roundHeader.innerHTML = '<div style="height:1px; flex:1; background:#e5e7eb;"></div>' +
                            '<span class="text-xs font-semibold px-2" style="color: var(--color-gray-dark);">\u0e23\u0e2d\u0e1a\u0e17\u0e35\u0e48 ' + rd.round + '</span>' +
                            '<div style="height:1px; flex:1; background:#e5e7eb;"></div>';
                        prevList.appendChild(roundHeader);

                        // Names as compact badges
                        var badgeContainer = document.createElement('div');
                        badgeContainer.className = 'flex flex-wrap gap-1.5';
                        rd.names.forEach(function(name) {
                            var badge = document.createElement('span');
                            badge.className = 'prev-winner-badge';
                            badge.title = name;
                            badge.textContent = name;
                            badgeContainer.appendChild(badge);
                        });
                        prevList.appendChild(badgeContainer);
                    });
                }
            }

            clearBtn.addEventListener('click', function() {
                allPrevWinners = [];
                prevRounds = [];
                renderPrevWinners();
                resetView();
            });
        })();
    </script>
@endsection
