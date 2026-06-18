{{--
╔══════════════════════════════════════════════════════════════════════╗
║  SUBDASHBOARD — แบบประเมินรายฟอร์ม                                 ║
║  DATA FROM SubDashboardController::index()                          ║
║  ────────────────────────────────────────────────────────────────   ║
║  $form              Form model  (Form_json cast → array)           ║
║  $surveyName        Form_name                                       ║
║  $respondents       count(Response) where Form_id                  ║
║  $quota             Form_limit  (default 100)                      ║
║  $createdDate       Form_end_date  ไทย พ.ศ. formatted             ║
║  $responseRate      round((respondents/quota)*100, 1)              ║
║  $formId            Form.Form_id                                    ║
║  $formUuid          Form.Form_uuid  (used in all routes)           ║
║  $questionTypes     unique[] type strings found in Form_json       ║
║  $canEdit           bool  (role check + no-responses lock)         ║
║  $editUrl           route('Form.edit', uuid) or null               ║
║  $lockedByResponses bool  (true when respondents > 0)              ║
║  $currentUserRole / $formOwnerRole  role name strings              ║
║                                                                      ║
║  AJAX  GET /Form/{uuid}/subdashboard/graph                          ║
║    →  { questions:[{id,label,type,options:[],parentPanelId}],       ║
║          chart:{questionId,labels:[],data:[]} }                      ║
║  Types in graph API: radio, checkbox, select, multiselect,          ║
║                      rating, boolean, ranking                        ║
║                                                                      ║
║  UI SECTIONS                                                         ║
║    §1  Header bar  (back · form name · Group/List · kebab)          ║
║    §2  Filter panel (date range · status · tool-type cards)         ║
║    §3  Content area (question list · bottom bar)                    ║
║    §4  Results area (charts – shown on "ดูผลลัพธ์")               ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

@extends('Layouts.MainLayout')

@section('title', ($surveyName ?? 'แบบประเมิน') . ' – ภาพรวม')

@section('content')

{{-- ── compute tool-type counts from Form_json ────────────────────── --}}
@php
    /*
     * $toolDefs  maps UI key → display label, internal type strings, and question count.
     * Counts are filled by recursively walking Form_json['pages'][*]['elements'].
     * Mirrors the traversal in SubDBGraphController::graph().
     */
    $toolDefs = [
        'radio'    => ['label' => 'Radio',    'types' => ['radio'],                'count' => 0],
        'rating'   => ['label' => 'Rating',   'types' => ['rating'],               'count' => 0],
        'boolean'  => ['label' => 'Yes/No',   'types' => ['boolean'],              'count' => 0],
        'checkbox' => ['label' => 'Checkbox', 'types' => ['checkbox'],             'count' => 0],
        'select'   => ['label' => 'Dropdown', 'types' => ['select','multiselect'], 'count' => 0],
        'ranking'  => ['label' => 'Ranking',  'types' => ['ranking'],              'count' => 0],
    ];

    $countQ = function (array $els) use (&$countQ, &$toolDefs): void {
        foreach ($els as $el) {
            $t = $el['type'] ?? null;
            if (!$t) continue;
            if (in_array($t, ['panel','paneldynamic','page'], true)) {
                $ch = $el['elements'] ?? $el['items'] ?? $el['templateElements'] ?? [];
                if (!empty($ch)) $countQ($ch);
                continue;
            }
            foreach ($toolDefs as $k => &$d) {
                if (in_array($t, $d['types'], true)) { $d['count']++; break; }
            }
            unset($d);
        }
    };

    if (!empty($form) && !empty($form->Form_json)) {
        foreach ($form->Form_json['pages'] ?? [] as $pg) {
            $countQ($pg['elements'] ?? $pg['questions'] ?? []);
        }
    }

    // Default values for date inputs (Y-m-d format for HTML <input type="date">)
    $startInput = ($form && $form->Form_start_date) ? $form->Form_start_date->format('Y-m-d') : '';
    $endInput   = ($form && $form->Form_end_date)   ? $form->Form_end_date->format('Y-m-d')   : '';
@endphp

<div id="subWrap"
     style="max-height:calc(100vh - 80px);overflow-y:auto;
            padding-right:4px;padding-bottom:24px;
            scrollbar-width:thin;scrollbar-color:#d1d5db transparent;">

{{-- ════════════════════════════════════════════════════════════════
     §1  HEADER BAR
════════════════════════════════════════════════════════════════ --}}
<div class="rounded-xl px-5 py-3 flex items-center justify-between mb-5 shadow-md"
     style="background:linear-gradient(90deg,#4361ee 0%,#3a0ca3 100%);">

    {{-- Back --}}
    <a href="{{ route('Form.list') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg font-semibold text-sm
              hover:opacity-90 transition-opacity flex-shrink-0"
       style="background:var(--color-primary,#F5A623);color:#111;">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
             stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        กลับ
    </a>

    {{-- Form name --}}
    <div class="flex-1 min-w-0 px-4 text-center">
        <h2 class="text-base font-bold text-white truncate">{{ $surveyName ?? 'ชื่อแบบประเมิน' }}</h2>
    </div>

    {{-- Right: view toggle + kebab --}}
    <div class="flex items-center gap-2 flex-shrink-0">

        {{-- Group / List toggle — เป็นปุ่มมีพื้นหลัง (active = สีเหลืองแบบปุ่ม "กลับ")
             ปุ่มชุดนี้ + ปุ่มที่ส่วนผลลัพธ์ ใช้ data-view-mode ร่วมกัน คุมด้วย initViewToggle() --}}
        <div class="flex items-center gap-1.5">
            <button type="button" data-view-mode="group" data-view-ctx="dark"
                    class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                           text-xs font-semibold transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                Group
            </button>
            <button type="button" data-view-mode="list" data-view-ctx="dark"
                    class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                           text-xs font-semibold transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6"  x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
                List
            </button>
        </div>

        {{-- Kebab --}}
        <div class="relative">
            <button id="kebabBtn" type="button"
                    class="p-2 rounded-lg transition-colors"
                    style="background:rgba(255,255,255,0.18);"
                    aria-label="เมนูเพิ่มเติม">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white"
                     fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="5"  r="1.5"/>
                    <circle cx="12" cy="12" r="1.5"/>
                    <circle cx="12" cy="19" r="1.5"/>
                </svg>
            </button>
            <div id="kebabMenu"
                 class="hidden absolute right-0 top-full mt-2 w-48 bg-white
                        rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                <a href="{{ isset($formUuid) ? route('Form.users', $formUuid) : '#' }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    ผู้ทำ
                </a>

                @if($canEdit && $editUrl)
                <a href="{{ $editUrl }}"
                   class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                 m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    แก้ไข
                </a>
                @else
                <button id="editDeniedBtn" type="button"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700
                               hover:bg-gray-50 transition-colors w-full text-left"
                        data-current-role="{{ $currentUserRole }}"
                        data-owner-role="{{ $formOwnerRole }}"
                        data-locked-by-responses="{{ $lockedByResponses ? 'true' : 'false' }}">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                 m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    แก้ไข
                </button>
                @endif

                <form id="cloneForm"
                      action="{{ isset($formUuid) ? route('Form.clone', $formUuid) : '#' }}"
                      method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700
                                   hover:bg-gray-50 transition-colors w-full text-left">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2
                                     m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        โคลนแบบประเมิน
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §2  FILTER PANEL  (hidden in List mode)
════════════════════════════════════════════════════════════════ --}}
<div id="filterPanel" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-5">

    {{-- Panel header --}}
    <div class="flex items-center justify-between mb-5">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19
                         a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            <span class="font-semibold text-gray-800">ตัวกรองข้อมูล</span>
        </div>
        <button id="resetFilters" type="button"
                class="inline-flex items-center gap-1.5 text-sm text-gray-400
                       hover:text-blue-600 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9
                         m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            รีเซ็ต
        </button>
    </div>

    {{-- Date range + status --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">วันที่เริ่มต้น</label>
            <div class="relative">
                <input type="date" id="filterStartDate" value="{{ $startInput }}"
                       class="w-full rounded-lg border border-gray-200 px-3 py-2.5 pr-9 text-sm
                              text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-transparent transition">
                <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5
                                 a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">วันที่สิ้นสุด</label>
            <div class="relative">
                <input type="date" id="filterEndDate" value="{{ $endInput }}"
                       class="w-full rounded-lg border border-gray-200 px-3 py-2.5 pr-9 text-sm
                              text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400
                              focus:border-transparent transition">
                <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5
                                 a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">สถานะ</label>
            <select id="filterStatus"
                    class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm
                           text-gray-700 bg-white focus:outline-none focus:ring-2
                           focus:ring-blue-400 focus:border-transparent transition">
                <option value="">ทั้งหมด</option>
                <option value="active">ใช้งาน</option>
                <option value="ended">สิ้นสุด</option>
            </select>
        </div>
    </div>

    {{-- Tool Type Cards --}}
    <div>
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-3">
            เลือก Tool Type &nbsp;·&nbsp; คลิกเพื่อเลือก/ยกเลิก
        </p>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">

            {{-- Radio --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['radio']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-blue-200 hover:bg-blue-50 cursor-pointer' }}"
                    data-key="radio" data-types="radio"
                    data-color="#3b82f6" data-color-light="#eff6ff"
                    {{ $toolDefs['radio']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-blue-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-blue-500 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2"/>
                        <circle cx="12" cy="12" r="4" fill="currentColor" stroke="none"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Radio</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['radio']['count'] }} ข้อ</span>
            </button>

            {{-- Rating --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['rating']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-purple-200 hover:bg-purple-50 cursor-pointer' }}"
                    data-key="rating" data-types="rating"
                    data-color="#8b5cf6" data-color-light="#f5f3ff"
                    {{ $toolDefs['rating']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-purple-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-purple-500 transition-colors duration-200"
                         fill="currentColor" viewBox="0 0 24 24">
                        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02
                                         12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Rating</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['rating']['count'] }} ข้อ</span>
            </button>

            {{-- Yes/No (boolean) --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['boolean']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-red-200 hover:bg-red-50 cursor-pointer' }}"
                    data-key="boolean" data-types="boolean"
                    data-color="#ef4444" data-color-light="#fff1f2"
                    {{ $toolDefs['boolean']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-red-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-red-500 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 12l3 3 5-5"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Yes/No</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['boolean']['count'] }} ข้อ</span>
            </button>

            {{-- Checkbox --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['checkbox']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-green-200 hover:bg-green-50 cursor-pointer' }}"
                    data-key="checkbox" data-types="checkbox"
                    data-color="#10b981" data-color-light="#f0fdf4"
                    {{ $toolDefs['checkbox']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-green-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-green-500 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <rect x="4" y="4" width="16" height="16" rx="2.5" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 12l3 3 5-5"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Checkbox</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['checkbox']['count'] }} ข้อ</span>
            </button>

            {{-- Dropdown (select + multiselect) --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['select']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-indigo-200 hover:bg-indigo-50 cursor-pointer' }}"
                    data-key="select" data-types="select,multiselect"
                    data-color="#6366f1" data-color-light="#eef2ff"
                    {{ $toolDefs['select']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-indigo-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-indigo-500 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 10h16M4 14h10"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 13l3 3-3 3"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Dropdown</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['select']['count'] }} ข้อ</span>
            </button>

            {{-- Ranking --}}
            <button type="button"
                    class="tool-card flex flex-col items-center gap-2 p-3 rounded-xl border-2
                           border-transparent select-none transition-all duration-200
                           {{ $toolDefs['ranking']['count'] === 0 ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'bg-gray-50 hover:border-amber-200 hover:bg-amber-50 cursor-pointer' }}"
                    data-key="ranking" data-types="ranking"
                    data-color="#f59e0b" data-color-light="#fffbeb"
                    {{ $toolDefs['ranking']['count'] === 0 ? 'disabled' : '' }}>
                <div class="tool-icon-wrap w-12 h-12 rounded-xl flex items-center justify-center bg-amber-50 transition-all duration-200">
                    <svg class="tool-icon-svg w-6 h-6 text-amber-500 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 6h18M3 10h14M3 14h10M3 18h6"/>
                    </svg>
                </div>
                <span class="tool-label text-xs font-bold text-gray-700">Ranking</span>
                <span class="text-xs text-gray-400">{{ $toolDefs['ranking']['count'] }} ข้อ</span>
            </button>

        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §3  CONTENT AREA  (hidden in List mode)
════════════════════════════════════════════════════════════════ --}}
<div id="contentSection" class="bg-white rounded-xl shadow-sm overflow-hidden"
     style="border: 2px solid #60a5fa;">

    {{-- Content header --}}
    <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-sm text-gray-800">เลือก Tool type เพื่อแสดงคำถาม</h3>
        <div id="typeTagsRow" class="flex gap-1.5 flex-wrap justify-end"></div>
    </div>

    {{-- Body --}}
    <div id="contentBody" class="min-h-52 p-5">

        {{-- Empty state (shown by default) --}}
        <div id="emptyState"
             class="flex flex-col items-center justify-center py-14 gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-gray-200"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2
                         M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-sm text-gray-400">กรุณาเลือก Tool Type ด้านบน</p>
        </div>

        {{-- Inline loading --}}
        <div id="contentLoading"
             class="hidden flex-col items-center justify-center py-14 gap-3">
            <div class="w-9 h-9 border-4 border-blue-500 border-t-transparent
                        rounded-full animate-spin"></div>
            <p class="text-sm text-gray-400">กำลังโหลดคำถาม...</p>
        </div>

        {{-- Group view (default view mode) --}}
        <div id="qGroupView" class="hidden space-y-4"></div>

        {{-- List view --}}
        <div id="qListView" class="hidden space-y-2"></div>

    </div>

    {{-- Bottom bar --}}
    <div class="px-5 py-3 border-t border-amber-100 bg-amber-50
                flex items-center justify-between">
        <span class="text-sm text-gray-600">
            เลือกแล้ว <span id="selectedCount" class="font-bold text-blue-600">0</span> ข้อ
        </span>
        <button id="viewResultsBtn" type="button" disabled
                class="inline-flex items-center gap-2 px-5 py-2 rounded-lg text-sm font-semibold
                       bg-blue-600 text-white hover:bg-blue-700
                       disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z
                         m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2
                         m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            ดูผลลัพธ์
        </button>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §4  RESULTS AREA  (hidden until "ดูผลลัพธ์" is clicked)
     โหมดการแสดงผลควบคุมด้วยปุ่ม Group / List ที่ส่วนหัว:
       • Group → กราฟ Stacked Bar รวมทุกข้อที่เลือก (type/จำนวนตัวเลือกเดียวกัน)
       • List  → กราฟรายข้อ เลือกชนิดกราฟให้เหมาะกับ Tool ของแต่ละข้อ
════════════════════════════════════════════════════════════════ --}}
<div id="resultsSection" class="hidden mt-5">
    <div class="flex items-center justify-between mb-3 gap-2 flex-wrap">
        <div class="flex items-center gap-2">
            <h3 class="font-semibold text-gray-800">ผลลัพธ์คำตอบ</h3>
            <span id="resultsModeBadge"
                  class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-50 text-blue-600"></span>
        </div>

        {{-- Quality of life: ปุ่ม Group/List ซ้ำตรงนี้ จะได้ไม่ต้องเลื่อนขึ้นไปสลับด้านบน
             ใช้ data-view-mode ร่วมกับปุ่มส่วนหัว → สลับโหมดแล้ว re-render ผลลัพธ์ทันที --}}
        <div class="flex items-center gap-2">
            <div class="flex items-center gap-1.5">
                <button type="button" data-view-mode="group" data-view-ctx="light"
                        class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                               text-xs font-semibold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    Group
                </button>
                <button type="button" data-view-mode="list" data-view-ctx="light"
                        class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                               text-xs font-semibold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <line x1="3" y1="6"  x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                    List
                </button>
            </div>
            <button id="closeResultsBtn" type="button"
                    class="text-xs text-gray-400 hover:text-gray-700 transition-colors">
                ✕ ปิด
            </button>
        </div>
    </div>
    <div id="chartsContainer" class="space-y-4">
        {{-- Chart cards injected by JS (ApexCharts) --}}
    </div>
</div>

</div>{{-- /subWrap --}}

@include('dashboard.partials.modal')
{{-- กล่องแจ้งเตือน "จำนวนตัวเลือกไม่เท่ากัน" สร้างด้วย JS (public/js/subdashboard.js → ensureOptionWarningModal) --}}
@include('Loading')

@endsection

@push('scripts')
{{-- ใช้ ApexCharts (Flowbite/Tailwind) ที่ bundle ไว้แล้วใน app.js → window.ApexCharts --}}
<script src="{{ asset('js/subdashboard-charts.js') }}?v={{ filemtime(public_path('js/subdashboard-charts.js')) }}"></script>
<script>
    // ── ฉีดค่าจากฝั่ง PHP ให้สคริปต์ภายนอก (public/js/subdashboard.js) ──
    window.SUBDASH_CONFIG = {
        graphUrl  : '{{ route('Form.subdashboard.graph', $formUuid ?? '') }}',
        startInput: '{{ $startInput }}',
        endInput  : '{{ $endInput }}',
        hasForm   : @json((bool)($formUuid ?? false)),
    };
</script>
<script src="{{ asset('js/subdashboard.js') }}?v={{ filemtime(public_path('js/subdashboard.js')) }}"></script>
@endpush
