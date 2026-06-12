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

        {{-- Group / List toggle — active = white underline, inactive = dim text --}}
        <div class="flex items-center gap-0.5">
            <button id="viewGroupBtn" type="button"
                    class="flex items-center gap-1.5 px-3 py-1.5
                           text-xs font-semibold text-white transition-all"
                    style="border-bottom:2px solid white;">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                Group
            </button>
            <button id="viewListBtn" type="button"
                    class="flex items-center gap-1.5 px-3 py-1.5
                           text-xs font-semibold transition-all"
                    style="color:rgba(255,255,255,0.5);border-bottom:2px solid transparent;">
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
     §3.5  LIST CHARTS AREA  (shown only in List mode)
     แสดง horizontal bar chart ทุกข้อ เรียงต่อกัน
════════════════════════════════════════════════════════════════ --}}
<div id="listChartsArea" class="hidden mt-5">
    <div id="listChartsContainer" class="space-y-4">
        {{-- Injected by buildListCharts() --}}
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §4  RESULTS AREA  (hidden until "ดูผลลัพธ์" is clicked)
════════════════════════════════════════════════════════════════ --}}
<div id="resultsSection" class="hidden mt-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-gray-800">ผลลัพธ์คำตอบ</h3>
        <button id="closeResultsBtn" type="button"
                class="text-xs text-gray-400 hover:text-gray-700 transition-colors">
            ✕ ปิด
        </button>
    </div>
    <div id="chartsContainer" class="space-y-4">
        {{-- Chart cards injected by JS --}}
    </div>
</div>

</div>{{-- /subWrap --}}

@include('dashboard.partials.modal')
@include('Loading')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/subdashboard-charts.js') }}"></script>
<script>
(function () {
'use strict';

// ─── Config (PHP → JS) ───────────────────────────────────────────────────
const GRAPH_URL   = '{{ route('Form.subdashboard.graph', $formUuid ?? '') }}';
const START_INPUT = '{{ $startInput }}';
const END_INPUT   = '{{ $endInput }}';

// ─── Tool-type colour map (mirrors blade) ────────────────────────────────
const TYPE_META = {
    radio:      { label: 'Radio',    color: '#3b82f6', types: ['radio'] },
    rating:     { label: 'Rating',   color: '#8b5cf6', types: ['rating'] },
    boolean:    { label: 'Yes/No',   color: '#ef4444', types: ['boolean'] },
    checkbox:   { label: 'Checkbox', color: '#10b981', types: ['checkbox'] },
    select:     { label: 'Dropdown', color: '#6366f1', types: ['select','multiselect'] },
    multiselect:{ label: 'Dropdown', color: '#6366f1', types: ['select','multiselect'] },
    ranking:    { label: 'Ranking',  color: '#f59e0b', types: ['ranking'] },
};
// Reverse map: raw type string → tool-card key
const TYPE_TO_KEY = {
    radio:'radio', rating:'rating', boolean:'boolean',
    checkbox:'checkbox', select:'select', multiselect:'select', ranking:'ranking'
};

// ─── State ───────────────────────────────────────────────────────────────
let allQuestions      = [];   // [{id,label,type,options,parentPanelId}]
let selectedKeys      = new Set();
let viewMode          = 'group';   // 'group' | 'list'
let chartInstances    = {};        // questionId → Chart.js (Group results)
let listChartInstances = {};       // questionId → Chart.js (List mode)

// ─── DOM refs ────────────────────────────────────────────────────────────
const emptyState     = document.getElementById('emptyState');
const contentLoading = document.getElementById('contentLoading');
const qGroupView     = document.getElementById('qGroupView');
const qListView      = document.getElementById('qListView');
const selectedCount  = document.getElementById('selectedCount');
const viewResultsBtn = document.getElementById('viewResultsBtn');
const resultsSection = document.getElementById('resultsSection');
const chartsContainer= document.getElementById('chartsContainer');
const typeTagsRow    = document.getElementById('typeTagsRow');

// ════════════════════════════════════════════════════════════════════════
// 1. LOAD QUESTIONS from graph API (on page load)
// ════════════════════════════════════════════════════════════════════════
async function loadQuestions() {
    showInlineLoading();
    try {
        const res  = await fetch(GRAPH_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const json = await res.json();
        allQuestions = json.questions ?? [];
    } catch (_) {
        allQuestions = [];
    }
    hideInlineLoading();

    // ── Pre-select tool types จาก URL parameter ?types=radio,checkbox ──
    // ส่งมาจาก dashboard เมื่อผู้ใช้เลือก type filter ก่อน click form
    const urlTypes = (new URLSearchParams(window.location.search).get('types') ?? '')
        .split(',').filter(Boolean);

    urlTypes.forEach(function (key) {
        const btn = document.querySelector('.tool-card[data-key="' + key + '"]:not([disabled])');
        if (btn && !selectedKeys.has(key)) {
            selectedKeys.add(key);
            activateCard(btn);
        }
    });

    renderContent();
    if (urlTypes.length > 0) renderTypeTags();
    window.hideLoading && window.hideLoading(); // dismiss page overlay
}

// ════════════════════════════════════════════════════════════════════════
// 2. TOOL-TYPE CARD TOGGLE
// ════════════════════════════════════════════════════════════════════════
function initToolCards() {
    document.querySelectorAll('.tool-card:not([disabled])').forEach(btn => {
        btn.addEventListener('click', function () {
            const key = this.dataset.key;
            if (selectedKeys.has(key)) {
                selectedKeys.delete(key);
                deactivateCard(this);
            } else {
                selectedKeys.add(key);
                activateCard(this);
            }
            renderContent();
            renderTypeTags();
            closeResults();
        });
    });
}

function activateCard(btn) {
    const color      = btn.dataset.color      ?? '#4361ee';
    const colorLight = btn.dataset.colorLight ?? '#eef2ff';
    btn.style.borderColor     = color;
    btn.style.backgroundColor = colorLight;
    const wrap = btn.querySelector('.tool-icon-wrap');
    if (wrap) wrap.style.backgroundColor = color;
    const svg  = btn.querySelector('.tool-icon-svg');
    if (svg)  svg.style.color = '#fff';
}

function deactivateCard(btn) {
    btn.style.borderColor     = '';
    btn.style.backgroundColor = '';
    const wrap = btn.querySelector('.tool-icon-wrap');
    if (wrap) wrap.style.backgroundColor = '';
    const svg  = btn.querySelector('.tool-icon-svg');
    if (svg)  svg.style.color = '';
}

// ════════════════════════════════════════════════════════════════════════
// 3. RENDER QUESTION LIST
// ════════════════════════════════════════════════════════════════════════
function renderContent() {
    if (selectedKeys.size === 0) {
        showEmptyState();
        return;
    }

    // Which raw types are wanted?
    const wantedTypes = new Set();
    selectedKeys.forEach(k => (TYPE_META[k]?.types ?? []).forEach(t => wantedTypes.add(t)));

    const filtered = allQuestions.filter(q => wantedTypes.has(q.type));

    selectedCount.textContent  = filtered.length;
    viewResultsBtn.disabled    = filtered.length === 0;

    hideEmptyState();
    viewMode === 'group' ? renderGroupView(filtered) : renderFlatView(filtered);
}

function renderGroupView(filtered) {
    qGroupView.classList.remove('hidden');
    qListView.classList.add('hidden');
    qGroupView.innerHTML = '';

    // Build per-key groups preserving selection order
    const groups = {};
    selectedKeys.forEach(k => { groups[k] = []; });

    filtered.forEach(q => {
        const key = TYPE_TO_KEY[q.type];
        if (key && groups.hasOwnProperty(key)) groups[key].push(q);
    });

    Object.entries(groups).forEach(([key, qs]) => {
        if (qs.length === 0) return;
        const color = TYPE_META[key]?.color ?? '#6b7280';
        const label = TYPE_META[key]?.label ?? key;

        const group = document.createElement('div');
        group.className = 'rounded-xl border border-gray-100 overflow-hidden';
        group.innerHTML = `
            <div class="flex items-center gap-2 px-4 py-2.5"
                 style="background:${hex(color,0.08)};border-left:4px solid ${color};">
                <span class="text-xs font-bold uppercase tracking-wider" style="color:${color};">${label}</span>
                <span class="text-xs text-gray-400">${qs.length} ข้อ</span>
            </div>
            <div class="divide-y divide-gray-50">
                ${qs.map((q, i) => `
                    <div class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                        <span class="mt-0.5 w-6 h-6 rounded-full flex items-center justify-center
                                     text-xs font-bold text-white flex-shrink-0"
                              style="background:${color};">${i + 1}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800">${esc(q.label)}</p>
                            ${q.options?.length > 0
                                ? `<p class="text-xs text-gray-400 mt-0.5 truncate">
                                       ${q.options.slice(0,4).map(esc).join(' · ')}${q.options.length > 4 ? ' …' : ''}
                                   </p>`
                                : ''}
                        </div>
                    </div>
                `).join('')}
            </div>`;
        qGroupView.appendChild(group);
    });
}

function renderFlatView(filtered) {
    qListView.classList.remove('hidden');
    qGroupView.classList.add('hidden');
    qListView.innerHTML = '';

    filtered.forEach((q, i) => {
        const color = TYPE_META[q.type]?.color ?? '#6b7280';
        const typeLabel = TYPE_META[q.type]?.label ?? q.type;
        const el = document.createElement('div');
        el.className = 'flex items-center gap-3 px-4 py-2.5 rounded-lg border border-gray-100 hover:border-blue-200 hover:bg-blue-50 transition-colors';
        el.innerHTML = `
            <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white flex-shrink-0"
                  style="background:${color};">${i + 1}</span>
            <span class="flex-1 text-sm text-gray-800 truncate">${esc(q.label)}</span>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                  style="background:${hex(color,0.12)};color:${color};">${typeLabel}</span>`;
        qListView.appendChild(el);
    });
}

// ════════════════════════════════════════════════════════════════════════
// 4. VIEW TOGGLE  (Group / List)
//    Group → filter panel + tool type selector + question list
//    List  → horizontal bar chart ทุกข้อ เรียงตรงๆ เลย
// ════════════════════════════════════════════════════════════════════════
function initViewToggle() {
    const gBtn           = document.getElementById('viewGroupBtn');
    const lBtn           = document.getElementById('viewListBtn');
    const filterPanel    = document.getElementById('filterPanel');
    const contentSection = document.getElementById('contentSection');
    const listChartsArea = document.getElementById('listChartsArea');
    if (!gBtn || !lBtn) return;

    function setActive(active, inactive) {
        active.style.color        = '#fff';
        active.style.borderBottom = '2px solid white';
        inactive.style.color        = 'rgba(255,255,255,0.5)';
        inactive.style.borderBottom = '2px solid transparent';
    }

    gBtn.addEventListener('click', function () {
        if (viewMode === 'group') return;
        viewMode = 'group';
        setActive(gBtn, lBtn);
        filterPanel.classList.remove('hidden');
        contentSection.classList.remove('hidden');
        listChartsArea.classList.add('hidden');
        destroyListCharts();
    });

    lBtn.addEventListener('click', function () {
        if (viewMode === 'list') return;
        viewMode = 'list';
        setActive(lBtn, gBtn);
        filterPanel.classList.add('hidden');
        contentSection.classList.add('hidden');
        listChartsArea.classList.remove('hidden');
        buildListCharts();
    });

    setActive(gBtn, lBtn); // initial state: Group active
}

// ════════════════════════════════════════════════════════════════════════
// 5. RESULTS — chart rendering
// ════════════════════════════════════════════════════════════════════════
function initResultsBtn() {
    viewResultsBtn.addEventListener('click', async function () {
        resultsSection.classList.remove('hidden');
        resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        await buildCharts();
    });
    document.getElementById('closeResultsBtn').addEventListener('click', closeResults);
}

function closeResults() {
    resultsSection.classList.add('hidden');
    Object.values(chartInstances).forEach(c => { try { c.destroy(); } catch(_){} });
    chartInstances = {};
    chartsContainer.innerHTML = '';
}

async function buildCharts() {
    chartsContainer.innerHTML = `
        <div class="flex items-center justify-center py-10">
            <div class="w-9 h-9 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        </div>`;

    const wantedTypes = new Set();
    selectedKeys.forEach(k => (TYPE_META[k]?.types ?? []).forEach(t => wantedTypes.add(t)));
    const targets = allQuestions.filter(q => wantedTypes.has(q.type));

    if (targets.length === 0) {
        chartsContainer.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">ไม่มีคำถามที่เลือก</p>';
        return;
    }

    chartsContainer.innerHTML = '';

    for (const q of targets) {
        const color     = TYPE_META[q.type]?.color ?? '#6b7280';
        const typeLabel = TYPE_META[q.type]?.label ?? q.type;
        const safeId    = safeAttr(q.id);

        const card = document.createElement('div');
        card.className = 'bg-white border border-gray-200 rounded-xl p-5 shadow-sm';
        card.innerHTML = `
            <div class="flex items-center gap-2 mb-4">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white"
                      style="background:${color};">${typeLabel}</span>
                <h4 class="font-semibold text-sm text-gray-800 truncate">${esc(q.label)}</h4>
            </div>
            <div class="relative" style="height:220px;">
                <canvas id="chart-${safeId}"></canvas>
            </div>`;
        chartsContainer.appendChild(card);

        try {
            const res  = await fetch(`${GRAPH_URL}?questionId=${encodeURIComponent(q.id)}`,
                                     { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            const cd   = json.chart ?? {};

            const canvas = document.getElementById(`chart-${safeId}`);
            if (!canvas || !cd.labels?.length) {
                if (canvas) canvas.closest('.relative').innerHTML =
                    '<p class="text-xs text-gray-400 text-center py-8">ยังไม่มีคำตอบ</p>';
                continue;
            }

            const palette  = makePalette(cd.labels.length);
            const isBar    = ['ranking','rating'].includes(q.type);
            const chartType= isBar ? 'bar' : 'doughnut';

            chartInstances[q.id] = new Chart(canvas.getContext('2d'), {
                type: chartType,
                data: {
                    labels: cd.labels,
                    datasets: [{
                        data: cd.data,
                        backgroundColor: isBar ? palette.map(c => c + 'bb') : palette,
                        borderColor    : isBar ? palette : '#fff',
                        borderWidth    : isBar ? 1 : 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display : !isBar,
                            position: 'right',
                            labels  : { boxWidth: 12, font: { size: 11 } }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` ${ctx.label}: ${ctx.raw} ครั้ง`
                            }
                        }
                    },
                    ...(isBar
                        ? { scales: {
                                y: { beginAtZero: true, ticks: { font: { size: 11 } } },
                                x: { ticks: { font: { size: 11 } } }
                          }}
                        : { cutout: '52%' })
                }
            });
        } catch (_) { /* skip failed charts */ }
    }
}

// ════════════════════════════════════════════════════════════════════════
// 5.5  LIST MODE — build horizontal bar charts for every question
// ════════════════════════════════════════════════════════════════════════
function destroyListCharts() {
    Object.values(listChartInstances).forEach(c => { try { c.destroy(); } catch(_){} });
    listChartInstances = {};
    const container = document.getElementById('listChartsContainer');
    if (container) container.innerHTML = '';
}

async function buildListCharts() {
    const container = document.getElementById('listChartsContainer');
    if (!container) return;

    container.innerHTML = `
        <div class="flex items-center justify-center py-10">
            <div class="w-9 h-9 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        </div>`;

    if (allQuestions.length === 0) {
        container.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">ไม่มีคำถาม</p>';
        return;
    }

    destroyListCharts();

    for (const q of allQuestions) {
        const key       = TYPE_TO_KEY[q.type] ?? q.type;
        const color     = TYPE_META[key]?.color     ?? '#6b7280';
        const typeLabel = TYPE_META[key]?.label     ?? q.type;
        const safeId    = safeAttr(q.id);
        const barH      = Math.max(100, (q.options?.length ?? 3) * 38 + 20);

        const card = document.createElement('div');
        card.className = 'bg-white border border-gray-200 rounded-xl p-5 shadow-sm';
        card.innerHTML = `
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full text-white flex-shrink-0"
                      style="background:${color};">${typeLabel}</span>
                <h4 class="font-semibold text-sm text-gray-800">${esc(q.label)}</h4>
            </div>
            <div class="relative" style="height:${barH}px;">
                <canvas id="listchart-${safeId}"></canvas>
            </div>`;
        container.appendChild(card);

        try {
            const res  = await fetch(`${GRAPH_URL}?questionId=${encodeURIComponent(q.id)}`,
                                     { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const json = await res.json();
            const cd   = json.chart ?? {};
            const canvas = document.getElementById(`listchart-${safeId}`);

            if (!canvas || !cd.labels?.length) {
                if (canvas) canvas.closest('.relative').innerHTML =
                    '<p class="text-xs text-gray-400 text-center py-6">ยังไม่มีคำตอบ</p>';
                continue;
            }

            const palette = makePalette(cd.labels.length);

            listChartInstances[q.id] = new Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: cd.labels,
                    datasets: [{
                        data           : cd.data,
                        backgroundColor: palette.map(c => c + 'cc'),
                        borderColor    : palette,
                        borderWidth    : 1,
                    }]
                },
                options: {
                    indexAxis: 'y',   // horizontal bars
                    responsive       : true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend : { display: false },
                        tooltip: { callbacks: { label: ctx => ` ${ctx.raw} ครั้ง` } }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { font: { size: 11 } } },
                        y: { ticks: { font: { size: 11 } } }
                    }
                }
            });
        } catch (_) { /* skip failed charts */ }
    }
}

// ════════════════════════════════════════════════════════════════════════
// 6. RESET
// ════════════════════════════════════════════════════════════════════════
function initReset() {
    document.getElementById('resetFilters').addEventListener('click', function () {
        document.getElementById('filterStartDate').value = START_INPUT;
        document.getElementById('filterEndDate').value   = END_INPUT;
        document.getElementById('filterStatus').value    = '';

        selectedKeys.clear();
        document.querySelectorAll('.tool-card').forEach(deactivateCard);
        renderTypeTags();
        renderContent();
        closeResults();
    });
}

// ════════════════════════════════════════════════════════════════════════
// 7. KEBAB MENU
// ════════════════════════════════════════════════════════════════════════
function initKebab() {
    const btn  = document.getElementById('kebabBtn');
    const menu = document.getElementById('kebabMenu');
    if (!btn || !menu) return;
    btn.addEventListener('click', e => { e.stopPropagation(); menu.classList.toggle('hidden'); });
    document.addEventListener('click',   () => menu.classList.add('hidden'));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') menu.classList.add('hidden'); });
}

// ════════════════════════════════════════════════════════════════════════
// HELPERS
// ════════════════════════════════════════════════════════════════════════
function showInlineLoading() {
    emptyState.classList.add('hidden');
    contentLoading.classList.remove('hidden');
    contentLoading.classList.add('flex');
    qGroupView.classList.add('hidden');
    qListView.classList.add('hidden');
}
function hideInlineLoading() {
    contentLoading.classList.add('hidden');
    contentLoading.classList.remove('flex');
}
function showEmptyState() {
    emptyState.classList.remove('hidden');
    qGroupView.classList.add('hidden');
    qListView.classList.add('hidden');
    selectedCount.textContent = 0;
    viewResultsBtn.disabled   = true;
}
function hideEmptyState() {
    emptyState.classList.add('hidden');
}

function renderTypeTags() {
    typeTagsRow.innerHTML = '';
    selectedKeys.forEach(k => {
        const meta = TYPE_META[k];
        if (!meta) return;
        const tag = document.createElement('span');
        tag.className = 'text-xs font-medium px-2 py-0.5 rounded-full';
        tag.style.backgroundColor = hex(meta.color, 0.14);
        tag.style.color           = meta.color;
        tag.textContent           = meta.label;
        typeTagsRow.appendChild(tag);
    });
}

// hex color + alpha → rgba string
function hex(h, a) {
    const r = parseInt(h.slice(1,3),16);
    const g = parseInt(h.slice(3,5),16);
    const b = parseInt(h.slice(5,7),16);
    return `rgba(${r},${g},${b},${a})`;
}

function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function safeAttr(s) {
    return String(s ?? '').replace(/[^a-zA-Z0-9_-]/g, '_');
}
function makePalette(n) {
    const base = ['#3b82f6','#8b5cf6','#ef4444','#10b981','#f59e0b','#06b6d4','#ec4899','#84cc16','#f97316','#6366f1'];
    return Array.from({ length: n }, (_, i) => base[i % base.length]);
}

// ════════════════════════════════════════════════════════════════════════
// BOOT
// ════════════════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function () {
    initToolCards();
    initViewToggle();
    initResultsBtn();
    initReset();
    initKebab();

    if (typeof initEditDeniedHandler === 'function') initEditDeniedHandler();

    // Show loading overlay while questions are being fetched
    window.showLoading && window.showLoading();

    if ('{{ $formUuid ?? '' }}') {
        loadQuestions();
    } else {
        window.hideLoading && window.hideLoading();
    }
});

})();
</script>
@endpush
