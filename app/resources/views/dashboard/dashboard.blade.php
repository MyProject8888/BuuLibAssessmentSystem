@extends('Layouts.MainLayout')

{{--
╔══════════════════════════════════════════════════════════════════════════╗
║  DASHBOARD — หน้าหลัก                                                   ║
║  DATA FROM DashboardController::index()                                 ║
║  ──────────────────────────────────────────────────────────────────     ║
║  $activeFormsCount    จำนวน Form ที่ใช้งานอยู่                        ║
║  $pendingFormsCount   จำนวน Form ที่รอดำเนินการ                       ║
║  $inactiveFormsCount  จำนวน Form ที่สิ้นสุดแล้ว                       ║
║  $totalFormsCount     จำนวน Form ทั้งหมด                               ║
║  $notifications[]     การแจ้งเตือน (level: 'day'|'final')             ║
║  $allForms[]          ทุก Form ของ user (มี responses_count, uuid)     ║
║  $formTypes[]         [ Form_id => ['radio','checkbox',...] ]           ║
║                         → ประเภท tool type ที่มีในแต่ละ Form           ║
║  $now                 Carbon (Asia/Bangkok)                              ║
║                                                                          ║
║  DATA FLOW                                                               ║
║  1. Stat cards → filter table (JS)                                      ║
║  2. Tool Type cards → filter table (JS) + ส่ง ?types= ไป subdashboard  ║
║  3. คลิก row → route('Form.subdashboard', uuid) + ?types=xxx           ║
║  4. Subdashboard อ่าน ?types= แล้ว pre-select tool type อัตโนมัติ     ║
╚══════════════════════════════════════════════════════════════════════════╝
--}}

@section('content')
<div class="space-y-5">

{{-- ════════════════════════════════════════════════════════════════
     §1  DATE PICKER BAR
════════════════════════════════════════════════════════════════ --}}
<div class="rounded-lg p-3 flex flex-col md:flex-row items-center justify-between
            text-white shadow-md" style="background:var(--color-third);">
    <div>
        <h2 class="text-xl font-bold">ช่วงเวลา</h2>
        <p class="text-blue-200 text-sm">เลือกช่วงเวลาเพื่อดูข้อมูลแบบประเมิน</p>
    </div>
    <div class="flex items-center gap-4 mt-4 md:mt-0">
        <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
            <input type="date" id="dashStartDate"
                   class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
        </div>
        <span class="font-bold text-lg">ถึง</span>
        <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
            <input type="date" id="dashEndDate"
                   class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §2  STAT CARDS  (click → filter table)
════════════════════════════════════════════════════════════════ --}}
@php
    /*
     * Stat cards (คลิก → กรองตาราง). 4 ใบแรกโครงสร้างเหมือนกันจึงวนด้วย $statCards
     * การ์ด "การแจ้งเตือน" แยกไว้ด้านล่างเพราะมี rotator + สถานะว่าง/ไม่ว่าง
     */
    $statCards = [
        ['filter' => 'active',  'label' => 'แบบประเมินที่ใช้งาน',      'value' => $activeFormsCount ?? 0,   'iconBg' => 'bg-green-50',  'iconColor' => 'text-green-600',  'path' => 'M5 13l4 4L19 7'],
        ['filter' => 'pending', 'label' => 'แบบประเมินที่รอดำเนินการ', 'value' => $pendingFormsCount ?? 0,  'iconBg' => 'bg-yellow-50', 'iconColor' => 'text-yellow-600', 'path' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['filter' => 'ended',   'label' => 'แบบประเมินที่สิ้นสุด',     'value' => $inactiveFormsCount ?? 0, 'iconBg' => 'bg-gray-100',  'iconColor' => 'text-gray-500',   'path' => 'M6 18L18 6M6 6l12 12'],
        ['filter' => 'all',     'label' => 'แบบประเมินทั้งหมด',        'value' => $totalFormsCount ?? 0,    'iconBg' => 'bg-blue-50',   'iconColor' => 'text-blue-600',   'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2 M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2 m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
    ];
@endphp

<div class="flex flex-wrap gap-4">

    @foreach ($statCards as $card)
    <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100
                flex-1 min-w-[160px] filter-card cursor-pointer" data-filter="{{ $card['filter'] }}">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">{{ $card['label'] }}</h3>
                @if ($card['filter'] === 'pending')
                    {{-- แสดง 2 ชนิด: รอดำเนินการ (ชื่อไม่มี "[ร่าง]") และ แบบร่าง (ชื่อขึ้นต้น "[ร่าง]") --}}
                    <div class="flex items-baseline gap-4">
                        <div>
                            <span class="text-2xl font-bold text-gray-800">{{ number_format($pendingStatusCount ?? 0) }}</span>
                            <span class="text-xs text-gray-500 ml-1">รอดำเนินการ</span>
                        </div>
                        <div>
                            <span class="text-2xl font-bold text-gray-800">{{ number_format($draftStatusCount ?? 0) }}</span>
                            <span class="text-xs text-gray-500 ml-1">แบบร่าง</span>
                        </div>
                    </div>
                @else
                    <div class="text-2xl font-bold text-gray-800">{{ number_format($card['value']) }}</div>
                @endif
            </div>
            <div class="p-2 {{ $card['iconBg'] }} rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ $card['iconColor'] }}"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['path'] }}"/>
                </svg>
            </div>
        </div>
    </div>
    @endforeach

    {{-- การแจ้งเตือน --}}
    <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100
                flex-1 min-w-[200px] filter-card cursor-pointer" data-filter="notify">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-gray-500 text-sm font-medium mb-1">การแจ้งเตือนล่าสุด</h3>
                @if(!empty($notifications) && count($notifications) > 0)
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center bg-red-500 text-white
                                 rounded-full h-5 w-5 text-xs font-bold">!</span>
                    <div>
                        <p id="notifMessage" class="text-xs text-red-500 line-clamp-1">{{ $notifications[0]['message'] ?? '' }}</p>
                        <p id="notifRemaining" class="text-xs text-gray-400">{{ $notifications[0]['remaining'] ?? '' }}</p>
                    </div>
                </div>
                <div class="text-xs text-blue-600">
                    <span id="notifIndex">1</span>/<span>{{ count($notifications) }}</span>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center bg-green-500 text-white
                                 rounded-full h-5 w-5 text-xs font-bold">✓</span>
                    <p class="text-xs text-gray-600">ไม่มีการแจ้งเตือน</p>
                </div>
                @endif
            </div>
            <div class="p-2 bg-red-50 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                             a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341
                             C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5
                             m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §3  TOOL TYPE FILTER
     เลือกประเภทคำถามที่ต้องการดู → กรองตาราง + ส่งต่อไป subdashboard
════════════════════════════════════════════════════════════════ --}}
@php
    /*
     * นับว่ามีกี่ Form ที่มี tool type แต่ละประเภท
     * $formTypes = [ Form_id => ['radio','checkbox',...] ]  (จาก DashboardController)
     */
    $typeCardCounts = ['radio'=>0,'rating'=>0,'boolean'=>0,'checkbox'=>0,'select'=>0,'ranking'=>0];
    foreach (($formTypes ?? []) as $types) {
        foreach ($types as $t) {
            if (isset($typeCardCounts[$t])) $typeCardCounts[$t]++;
        }
    }

    $toolCards = [
        'radio'    => ['label' => 'Radio',    'color' => '#3b82f6', 'light' => '#eff6ff'],
        'rating'   => ['label' => 'Rating',   'color' => '#8b5cf6', 'light' => '#f5f3ff'],
        'boolean'  => ['label' => 'Yes/No',   'color' => '#ef4444', 'light' => '#fff1f2'],
        'checkbox' => ['label' => 'Checkbox', 'color' => '#10b981', 'light' => '#f0fdf4'],
        'select'   => ['label' => 'Dropdown', 'color' => '#6366f1', 'light' => '#eef2ff'],
        'ranking'  => ['label' => 'Ranking',  'color' => '#f59e0b', 'light' => '#fffbeb'],
    ];
@endphp

<div class="bg-white rounded-lg shadow-md border border-gray-100 p-4">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19
                         a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            <span class="text-sm font-semibold text-gray-700">กรองตาม Tool Type</span>
            <span class="text-xs text-gray-400">(คลิกเลือก — form ที่มี type นั้นจะแสดง)</span>
        </div>
        <button id="clearTypeFilter" type="button"
                class="hidden text-xs text-gray-400 hover:text-blue-600 transition-colors underline">
            ล้างตัวกรอง
        </button>
    </div>

    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
        @foreach ($toolCards as $typeKey => $card)
        @php $cnt = $typeCardCounts[$typeKey] ?? 0; @endphp
        <button type="button"
                class="type-card flex flex-col items-center gap-1 py-3 px-2 rounded-xl
                       border-2 border-transparent transition-all duration-200 select-none
                       {{ $cnt === 0
                           ? 'opacity-40 cursor-not-allowed bg-gray-50'
                           : 'bg-gray-50 cursor-pointer hover:border-gray-200' }}"
                data-type-key="{{ $typeKey }}"
                data-color="{{ $card['color'] }}"
                data-light="{{ $card['light'] }}"
                {{ $cnt === 0 ? 'disabled' : '' }}>
            <span class="text-xs font-bold text-gray-700">{{ $card['label'] }}</span>
            <span class="type-count text-2xl font-black leading-none" style="color:{{ $card['color'] }};">{{ $cnt }}</span>
            <span class="text-xs text-gray-400">แบบ</span>
        </button>
        @endforeach
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §3.5  SUMMARY CHARTS  (สรุปรวมเป็นกราฟ — สะท้อน block/ตัวกรองที่เลือก)
     ค่าเริ่มต้น: แบบประเมินทั้งหมด · มีปุ่ม toggle เปิด/ปิดการแสดงกราฟ
════════════════════════════════════════════════════════════════ --}}
<div class="bg-white rounded-lg shadow-md border border-gray-100 p-4" id="chartPanel">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9
                         a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5
                         a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="text-sm font-semibold text-gray-700">กราฟสรุปแบบประเมิน</span>
            <span id="chartScopeLabel"
                  class="text-xs font-medium px-2 rounded-full bg-blue-50 text-blue-600"
                  style="padding-top:2px;padding-bottom:2px;">แบบประเมินทั้งหมด</span>
        </div>
        {{-- Toggle เปิด/ปิดกราฟ --}}
        <button id="chartToggleBtn" type="button" role="switch" aria-checked="true"
                class="flex items-center gap-2 text-xs text-gray-500 select-none">
            <span id="chartToggleText">ซ่อนกราฟ</span>
            <span id="chartToggleTrack"
                  class="relative inline-block w-10 h-5 rounded-full bg-blue-500 transition-colors duration-200">
                <span id="chartToggleDot"
                      class="absolute w-4 h-4 bg-white rounded-full shadow transition-transform duration-200"
                      style="top:2px;left:2px;transform:translateX(20px);"></span>
            </span>
        </button>
    </div>

    <div id="chartBody" class="flex flex-col md:flex-row gap-4 mt-4">
        {{-- กราฟวงแหวน: สัดส่วนตามประเภทเครื่องมือ --}}
        <div class="flex-1 border border-gray-100 rounded-xl p-3" style="min-width:0;">
            <p class="text-xs font-semibold text-gray-600 mb-1">แยกตามประเภทเครื่องมือ (Tool Type)</p>
            <div class="relative" style="height:300px;">
                <div id="toolTypeDonut" class="h-full w-full"></div>
                <div id="toolTypeDonutEmpty"
                     class="absolute inset-0 hidden items-center justify-center text-xs text-gray-300">
                    ไม่มีข้อมูลสำหรับตัวกรองนี้
                </div>
            </div>
        </div>

        {{-- กราฟแท่งแนวนอน: อันดับผู้ตอบแบบประเมิน --}}
        <div class="flex-1 border border-gray-100 rounded-xl p-3" style="min-width:0;">
            <p class="text-xs font-semibold text-gray-600 mb-1">อันดับผู้ตอบแบบประเมิน (สูงสุด 10 อันดับ)</p>
            <div class="relative" style="height:300px;">
                <div id="responsesBar" class="h-full w-full"></div>
                <div id="responsesBarEmpty"
                     class="absolute inset-0 hidden items-center justify-center text-xs text-gray-300">
                    ไม่มีข้อมูลสำหรับตัวกรองนี้
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     §4  FORMS TABLE
     data-types  = comma-separated tool-type keys ที่มีใน form นี้
     data-status = active | pending | ended
     data-suburl = URL ของ subdashboard (JS จะเพิ่ม ?types= ต่อท้าย)
════════════════════════════════════════════════════════════════ --}}
<div class="bg-white rounded-lg shadow-md border border-gray-100 p-4">
    <h3 class="text-lg font-medium text-gray-800 mb-3">รายการแบบประเมิน</h3>
    <div class="table-scroll rounded-lg" style="max-height:400px;overflow-y:scroll;overflow-x:auto;">
        <table id="formsTable" class="w-full text-sm text-gray-800 border-collapse">
            <thead class="text-base text-gray-900 uppercase bg-[#FFD700]
                          border-b border-black sticky top-0 z-10">
                <tr>
                    <th id="sortByResponses"
                        class="px-4 py-2 text-left font-bold text-xs cursor-pointer select-none whitespace-nowrap hover:bg-yellow-300 transition-colors"
                        title="คลิกเพื่อเรียงตามจำนวนผู้ตอบ (มากที่สุด ↔ น้อยที่สุด)">
                        ชื่อแบบประเมิน
                        <span id="respSortArrow" class="ml-1 text-[10px] align-middle">▼</span>
                    </th>
                    <th class="px-4 py-2 text-left font-bold text-xs">สถานะ</th>
                    <th class="px-4 py-2 text-left font-bold text-xs">วันที่เริ่ม</th>
                    <th class="px-4 py-2 text-left font-bold text-xs">วันที่สิ้นสุด</th>
                    <th class="px-4 py-2 text-left font-bold text-xs">Tool Types</th>
                    <th class="w-20 px-4 py-2 text-center font-bold text-xs">ผู้ตอบ</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // ค่าคงที่ที่ใช้ทุกแถว — นิยามครั้งเดียวนอกลูป (ไม่ขึ้นกับแต่ละ $f)
                    $fmtDate = fn($dt) => $dt
                        ? $dt->copy()->setTimezone('Asia/Bangkok')->locale('th')->translatedFormat('j M Y')
                        : '-';
                    $badgeCfg = [
                        'radio'    => ['Radio', '#3b82f6'],
                        'rating'   => ['Rating','#8b5cf6'],
                        'boolean'  => ['Y/N',   '#ef4444'],
                        'checkbox' => ['CB',    '#10b981'],
                        'select'   => ['Drop',  '#6366f1'],
                        'ranking'  => ['Rank',  '#f59e0b'],
                    ];
                @endphp
                @foreach($allForms as $f)
                @php
                    // ── คำนวณสถานะของ Form ────────────────────────────────────
                    $start = $f->Form_start_date; // Carbon (cast ใน Model)
                    $end   = $f->Form_end_date;   // Carbon (cast ใน Model)

                    // ตรงกับ controller:
                    // ended  = end_date < now (หมดเวลาแล้ว, ไม่ว่า status)
                    // active = status=1 AND (ไม่มี start หรือ start<=now) AND ไม่ expired
                    // pending = ทุกอย่างนอกจากนั้น (draft, รอเริ่ม, inactive ที่ยังไม่หมดอายุ)
                    if ($end && $end->lt($now)) {
                        $rowStatus = 'ended';
                    } elseif ($f->Form_status == 1 && (!$start || $start->lte($now))) {
                        $rowStatus = 'active';
                    } else {
                        $rowStatus = 'pending';
                    }

                    $statusLabel = match ($rowStatus) {
                        'active'  => 'ใช้งาน',
                        'pending' => 'รอดำเนิน',
                        'ended'   => 'สิ้นสุด',
                        default   => '-',
                    };

                    // ── Tool types ที่มีใน Form นี้ ───────────────────────────
                    // $formTypes[Form_id] → ['radio','checkbox',...] (จาก Controller)
                    $fTypes   = $formTypes[$f->Form_id] ?? [];
                    $typesStr = implode(',', $fTypes);

                    // ── URL ของ subdashboard ──────────────────────────────────
                    $subUrl = route('Form.subdashboard', $f->Form_uuid ?? $f->Form_id);
                @endphp
                <tr class="border-b hover:bg-gray-50 cursor-pointer form-row"
                    data-status="{{ $rowStatus }}"
                    data-end="{{ $end ? $end->toIso8601String() : '' }}"
                    data-types="{{ $typesStr }}"
                    data-responses="{{ (int) ($f->responses_count ?? 0) }}"
                    data-suburl="{{ $subUrl }}"
                    onclick="goToSubdashboard(this)">

                    <td class="px-4 py-2 text-xs font-medium">{{ $f->Form_name ?? '-' }}</td>
                    <td class="px-4 py-2 text-xs">{{ $statusLabel }}</td>
                    <td class="px-4 py-2 text-xs">{{ $fmtDate($start) }}</td>
                    <td class="px-4 py-2 text-xs">{{ $fmtDate($end) }}</td>
                    <td class="px-4 py-2 text-xs">
                        @forelse ($fTypes as $tk)
                        @php [$bl, $bc] = $badgeCfg[$tk] ?? [$tk, '#6b7280']; @endphp
                        <span class="inline-block text-white text-xs px-1.5 py-0.5 rounded mr-0.5"
                              style="background:{{ $bc }};font-size:10px;">{{ $bl }}</span>
                        @empty
                        <span class="text-gray-300 text-xs">–</span>
                        @endforelse
                    </td>
                    <td class="px-4 py-2 text-center text-xs font-medium">
                        {{ number_format($f->responses_count ?? 0) }}
                    </td>
                </tr>
                @endforeach
                {{-- empty state สำหรับ notify filter --}}
                <tr id="notifyEmptyRow" class="hidden">
                    <td colspan="6" class="px-4 py-12 text-center">
                        <div class="flex flex-col items-center gap-2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-200"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                                         a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341
                                         C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5
                                         m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <p class="text-sm font-medium">ยังไม่มีการแจ้งเตือนขณะนี้</p>
                            <p class="text-xs">ไม่มีแบบประเมินที่ใกล้หมดอายุภายใน 24 ชั่วโมง</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="text-xs text-gray-400 mt-2 text-right" id="tableCount">
        แสดง {{ $allForms->count() }} รายการ
    </p>
</div>

</div>{{-- /space-y-5 --}}

{{-- ════════════════════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════════════════════ --}}
<script>
(function () {
'use strict';

// ─── State ───────────────────────────────────────────────────────────────
let activeStatusFilter = 'all';   // สถานะที่เลือก: 'all'|'active'|'pending'|'ended'|'notify'
const selectedTypes = new Set();  // tool-type keys ที่เลือกอยู่ (เช่น 'radio', 'checkbox')
let chartsVisible = true;         // toggle เปิด/ปิดกราฟสรุป (§3.5)

// ─── DOM refs ────────────────────────────────────────────────────────────
const rows       = document.querySelectorAll('.form-row');
const statCards  = document.querySelectorAll('.filter-card');
const typeCards  = document.querySelectorAll('.type-card');
const countLabel = document.getElementById('tableCount');
const clearBtn   = document.getElementById('clearTypeFilter');
const tbody      = document.querySelector('#formsTable tbody');
const sortHeader = document.getElementById('sortByResponses');
const sortArrow  = document.getElementById('respSortArrow');
let respSortDir  = 'desc';   // 'desc' = ผู้ตอบมากที่สุดก่อน (default) · 'asc' = น้อยที่สุดก่อน

// ════════════════════════════════════════════════════════════════════════
// 1. NAVIGATE TO SUBDASHBOARD
//    ต่อท้าย URL ด้วย ?types=radio,checkbox ถ้ามีการเลือก tool type
// ════════════════════════════════════════════════════════════════════════
window.goToSubdashboard = function (row) {
    const base   = row.dataset.suburl;
    const params = [...selectedTypes].join(',');
    window.location = params ? base + '?types=' + encodeURIComponent(params) : base;
};

// ════════════════════════════════════════════════════════════════════════
// 2. UPDATE TYPE CARD COUNTS
//    นับจาก rows ที่ตรงกับ status filter ปัจจุบัน (ไม่รวม type filter)
//    → อัปเดตตัวเลขและ enable/disable บน tool type cards
// ════════════════════════════════════════════════════════════════════════
function matchesStatus(row) {
    const status = row.dataset.status;
    const endIso = row.dataset.end;
    switch (activeStatusFilter) {
        case 'all'    : return true;
        case 'active' : return status === 'active';
        case 'pending': return status === 'pending';
        case 'ended'  : return status === 'ended';
        case 'notify' :
            if (endIso) {
                const diff = (new Date(endIso).getTime() - Date.now()) / 1000;
                return diff > 0 && diff <= 86400;
            }
            return false;
        default: return true;
    }
}

function updateTypeCardCounts() {
    // นับ type จาก rows ที่ผ่าน status filter เท่านั้น
    const counts = {};
    rows.forEach(function (row) {
        if (!matchesStatus(row)) return;
        (row.dataset.types || '').split(',').filter(Boolean).forEach(function (t) {
            counts[t] = (counts[t] || 0) + 1;
        });
    });

    // อัปเดต UI ของ type cards
    document.querySelectorAll('.type-card').forEach(function (card) {
        const key = card.dataset.typeKey;
        const cnt = counts[key] || 0;
        const numEl = card.querySelector('.type-count');
        if (numEl) numEl.textContent = cnt;

        if (cnt === 0) {
            card.classList.add('opacity-40', 'cursor-not-allowed');
            card.classList.remove('cursor-pointer', 'hover:border-gray-200');
            card.disabled = true;
            // ถ้า type นี้ถูกเลือกอยู่ ให้ deselect ออก
            if (selectedTypes.has(key)) {
                selectedTypes.delete(key);
                card.style.borderColor     = '';
                card.style.backgroundColor = '';
            }
        } else {
            card.classList.remove('opacity-40', 'cursor-not-allowed');
            card.classList.add('cursor-pointer', 'hover:border-gray-200');
            card.disabled = false;
        }
    });

    if (clearBtn) clearBtn.classList.toggle('hidden', selectedTypes.size === 0);
}

// ════════════════════════════════════════════════════════════════════════
// 3. APPLY FILTER
//    Status filter  AND  Tool-type filter (OR ระหว่าง types)
// ════════════════════════════════════════════════════════════════════════
function applyFilter() {
    let visible = 0;

    rows.forEach(function (row) {
        const status  = row.dataset.status;
        const endIso  = row.dataset.end;
        const rowTypes = row.dataset.types ? row.dataset.types.split(',').filter(Boolean) : [];

        // ── Status filter ────────────────────────────────────────────
        let okStatus = false;
        switch (activeStatusFilter) {
            case 'all'     : okStatus = true; break;
            case 'active'  : okStatus = status === 'active'; break;
            case 'pending' : okStatus = status === 'pending'; break;
            case 'ended'   : okStatus = status === 'ended'; break;
            case 'notify'  :
                if (endIso) {
                    const diff = (new Date(endIso).getTime() - Date.now()) / 1000;
                    okStatus = diff > 0 && diff <= 86400;
                }
                break;
        }

        // ── Tool-type filter (OR logic) ──────────────────────────────
        const okType = selectedTypes.size === 0
            || rowTypes.some(t => selectedTypes.has(t));

        const show = okStatus && okType;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    if (countLabel) countLabel.textContent = 'แสดง ' + visible + ' รายการ';

    // แสดง empty state เมื่อกด notify และไม่มีรายการ
    const notifyEmptyRow = document.getElementById('notifyEmptyRow');
    if (notifyEmptyRow) {
        notifyEmptyRow.classList.toggle('hidden', !(activeStatusFilter === 'notify' && visible === 0));
    }

    updateCharts();   // อัปเดตกราฟสรุปให้ตรงกับตัวกรองปัจจุบัน
}

// ════════════════════════════════════════════════════════════════════════
// 4. STAT CARD CLICK → เปลี่ยน status filter + อัปเดต type counts
// ════════════════════════════════════════════════════════════════════════
statCards.forEach(function (card) {
    card.addEventListener('click', function () {
        statCards.forEach(function (c) {
            c.classList.remove('ring-2', 'ring-offset-2', 'ring-blue-200');
        });
        this.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
        activeStatusFilter = this.dataset.filter || 'all';
        updateTypeCardCounts();
        applyFilter();
    });
});

// ════════════════════════════════════════════════════════════════════════
// 5. TOOL TYPE CARD CLICK → toggle type filter
// ════════════════════════════════════════════════════════════════════════
typeCards.forEach(function (btn) {
    btn.addEventListener('click', function () {
        if (this.disabled) return;
        const key   = this.dataset.typeKey;
        const color = this.dataset.color;
        const light = this.dataset.light;

        if (selectedTypes.has(key)) {
            selectedTypes.delete(key);
            this.style.borderColor     = '';
            this.style.backgroundColor = '';
        } else {
            selectedTypes.add(key);
            this.style.borderColor     = color;
            this.style.backgroundColor = light;
        }

        if (clearBtn) clearBtn.classList.toggle('hidden', selectedTypes.size === 0);
        applyFilter();
    });
});

// ล้างตัวกรอง tool type ทั้งหมด
if (clearBtn) {
    clearBtn.addEventListener('click', function () {
        selectedTypes.clear();
        typeCards.forEach(function (btn) {
            btn.style.borderColor     = '';
            btn.style.backgroundColor = '';
        });
        this.classList.add('hidden');
        applyFilter();
    });
}

// ════════════════════════════════════════════════════════════════════════
// 5.5 SORT BY RESPONSES  (คลิกหัวคอลัมน์ "ชื่อแบบประเมิน")
//     desc = ผู้ตอบมากที่สุดก่อน (default) · คลิกอีกครั้ง → asc = น้อยที่สุดก่อน
//     เรียงแค่ลำดับ DOM ของ .form-row เท่านั้น ไม่ยุ่งกับ filter (display:none คงเดิม)
// ════════════════════════════════════════════════════════════════════════
function sortRows() {
    if (!tbody) return;
    Array.from(rows)
        .sort(function (a, b) {
            const av = Number(a.dataset.responses) || 0;
            const bv = Number(b.dataset.responses) || 0;
            return respSortDir === 'asc' ? av - bv : bv - av;
        })
        .forEach(function (row) { tbody.appendChild(row); });

    // ให้แถว empty-state อยู่ท้ายตารางเสมอ
    const emptyRow = document.getElementById('notifyEmptyRow');
    if (emptyRow) tbody.appendChild(emptyRow);

    if (sortArrow) sortArrow.textContent = respSortDir === 'asc' ? '▲' : '▼';
}

if (sortHeader) {
    sortHeader.addEventListener('click', function () {
        respSortDir = (respSortDir === 'desc') ? 'asc' : 'desc';
        sortRows();
    });
}

// ════════════════════════════════════════════════════════════════════════
// 5.7 SUMMARY CHARTS (กราฟสรุป — สะท้อนตัวกรอง status + tool type ที่เลือก)
//     · Donut : นับจำนวนแบบประเมินแยกตามประเภทเครื่องมือ
//     · Bar   : อันดับผู้ตอบแบบประเมินสูงสุด 10 อันดับ
//     ApexCharts มาจาก app.js (deferred module) จึง check typeof ตอนเรียกใช้
// ════════════════════════════════════════════════════════════════════════
const typeMeta = {
    radio:    { label: 'Radio',    color: '#3b82f6' },
    rating:   { label: 'Rating',   color: '#8b5cf6' },
    boolean:  { label: 'Yes/No',   color: '#ef4444' },
    checkbox: { label: 'Checkbox', color: '#10b981' },
    select:   { label: 'Dropdown', color: '#6366f1' },
    ranking:  { label: 'Ranking',  color: '#f59e0b' },
};
const scopeLabels = {
    all:'แบบประเมินทั้งหมด', active:'เฉพาะที่ใช้งาน', pending:'เฉพาะที่รอดำเนินการ',
    ended:'เฉพาะที่สิ้นสุด', notify:'เฉพาะที่ใกล้หมดเวลา',
};
let donutChart = null, barChart = null;

function visibleRows() {
    return Array.from(rows).filter(function (r) { return r.style.display !== 'none'; });
}

function buildDonut(labels, series, colors) {
    const el    = document.getElementById('toolTypeDonut');
    const empty = document.getElementById('toolTypeDonutEmpty');
    const hasData = series.length > 0;
    if (empty) { empty.classList.toggle('hidden', hasData); empty.classList.toggle('flex', !hasData); }
    if (!el || typeof ApexCharts === 'undefined') return;
    if (!hasData) { if (donutChart) { donutChart.destroy(); donutChart = null; } el.innerHTML = ''; return; }

    const opts = {
        chart:  { type: 'donut', height: '100%', fontFamily: 'inherit' },
        series: series, labels: labels, colors: colors,
        stroke: { width: 2 },
        legend: { position: 'bottom', fontSize: '12px', labels: { colors: '#6B7280' } },
        dataLabels: { enabled: true, formatter: function (v) { return Math.round(v) + '%'; }, style: { fontSize: '11px' } },
        plotOptions: { pie: { donut: { size: '62%', labels: { show: true, total: {
            show: true, label: 'รวม', fontSize: '13px', color: '#6B7280',
            formatter: function (w) { return w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0) + ' แบบ'; }
        } } } } },
        tooltip: { y: { formatter: function (v) { return v + ' แบบ'; } } },
    };
    if (donutChart) { donutChart.updateOptions(opts, true, true); }
    else { donutChart = new ApexCharts(el, opts); donutChart.render(); }
}

function buildBar(names, values) {
    const el    = document.getElementById('responsesBar');
    const empty = document.getElementById('responsesBarEmpty');
    const hasData = values.length > 0;
    if (empty) { empty.classList.toggle('hidden', hasData); empty.classList.toggle('flex', !hasData); }
    if (!el || typeof ApexCharts === 'undefined') return;
    if (!hasData) { if (barChart) { barChart.destroy(); barChart = null; } el.innerHTML = ''; return; }

    const opts = {
        chart:  { type: 'bar', height: '100%', toolbar: { show: false }, fontFamily: 'inherit' },
        series: [{ name: 'ผู้ตอบ', data: values }],
        plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '65%', distributed: true } },
        colors: ['#3b82f6','#6366f1','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4','#ec4899','#84cc16','#14b8a6'],
        dataLabels: { enabled: true, textAnchor: 'start', offsetX: 0,
            formatter: function (v) { return v; }, style: { fontSize: '11px', colors: ['#fff'] } },
        xaxis: { categories: names, labels: { style: { fontSize: '11px', colors: '#6B7280' } } },
        yaxis: { labels: { style: { fontSize: '11px', colors: '#6B7280' }, maxWidth: 170,
            formatter: function (v) { return (typeof v === 'string' && v.length > 24) ? v.slice(0, 24) + '…' : v; } } },
        legend: { show: false },
        grid: { borderColor: '#E5E7EB', strokeDashArray: 4 },
        tooltip: { y: { formatter: function (v) { return v + ' คน'; } } },
    };
    if (barChart) { barChart.updateOptions(opts, true, true); }
    else { barChart = new ApexCharts(el, opts); barChart.render(); }
}

function updateCharts() {
    // ป้ายขอบเขตข้อมูล (สถานะ + จำนวนประเภทที่เลือก)
    const scopeEl = document.getElementById('chartScopeLabel');
    if (scopeEl) {
        let txt = scopeLabels[activeStatusFilter] || 'แบบประเมินทั้งหมด';
        if (selectedTypes.size) txt += ' · ' + selectedTypes.size + ' ประเภท';
        scopeEl.textContent = txt;
    }

    if (!chartsVisible) return;   // ซ่อนอยู่ → ไม่ต้อง render (จะ render ตอนเปิดอีกครั้ง)

    const vis = visibleRows();

    // Donut: จำนวนแบบประเมินต่อประเภทเครื่องมือ
    const counts = {};
    vis.forEach(function (r) {
        (r.dataset.types || '').split(',').filter(Boolean).forEach(function (t) {
            counts[t] = (counts[t] || 0) + 1;
        });
    });
    const dLabels = [], dSeries = [], dColors = [];
    Object.keys(typeMeta).forEach(function (k) {
        if (counts[k]) { dLabels.push(typeMeta[k].label); dSeries.push(counts[k]); dColors.push(typeMeta[k].color); }
    });
    buildDonut(dLabels, dSeries, dColors);

    // Bar: top 10 ผู้ตอบ (ASC เพื่อให้อันดับสูงสุดอยู่บนสุดในกราฟแนวนอน)
    const top = vis
        .map(function (r) {
            const nameCell = r.querySelector('td');
            return { name: (nameCell ? nameCell.textContent : '-').trim(), val: Number(r.dataset.responses) || 0 };
        })
        .filter(function (o) { return o.val > 0; })
        .sort(function (a, b) { return b.val - a.val; })
        .slice(0, 10)
        .reverse();
    buildBar(top.map(function (o) { return o.name; }), top.map(function (o) { return o.val; }));
}

// Toggle เปิด/ปิดกราฟ (จำสถานะไว้ใน localStorage)
(function initChartToggle() {
    const btn   = document.getElementById('chartToggleBtn');
    const body  = document.getElementById('chartBody');
    const track = document.getElementById('chartToggleTrack');
    const dot   = document.getElementById('chartToggleDot');
    const txt   = document.getElementById('chartToggleText');
    if (!btn || !body) return;

    chartsVisible = localStorage.getItem('dashChartsHidden') !== '1';

    function apply() {
        body.classList.toggle('hidden', !chartsVisible);
        btn.setAttribute('aria-checked', chartsVisible ? 'true' : 'false');
        if (track) { track.classList.toggle('bg-blue-500', chartsVisible); track.classList.toggle('bg-gray-300', !chartsVisible); }
        if (dot)   { dot.style.transform = chartsVisible ? 'translateX(20px)' : 'translateX(0)'; }
        if (txt)   { txt.textContent = chartsVisible ? 'ซ่อนกราฟ' : 'แสดงกราฟ'; }
        if (chartsVisible) updateCharts();
    }

    btn.addEventListener('click', function () {
        chartsVisible = !chartsVisible;
        localStorage.setItem('dashChartsHidden', chartsVisible ? '0' : '1');
        apply();
    });

    apply();
})();

// ════════════════════════════════════════════════════════════════════════
// 6. NOTIFICATION ROTATOR (เปลี่ยนทุก 10 วินาที)
// ════════════════════════════════════════════════════════════════════════
(function initNotifRotator() {
    const notifs = @json($notifications ?? []);
    if (!notifs.length) return;

    const msgEl = document.getElementById('notifMessage');
    const remEl = document.getElementById('notifRemaining');
    const idxEl = document.getElementById('notifIndex');
    let idx = 0;

    function show(i) {
        const n = notifs[i];
        if (!n) return;
        if (msgEl) msgEl.textContent = n.message || '';
        if (remEl) remEl.textContent = n.remaining ? ('เหลืออีก ' + n.remaining) : '';
        if (idxEl) idxEl.textContent = i + 1;
    }

    show(0);
    setInterval(function () { idx = (idx + 1) % notifs.length; show(idx); }, 10000);
})();

// ════════════════════════════════════════════════════════════════════════
// INIT — show all on load, highlight "ทั้งหมด" card
// ════════════════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function () {
    const allCard = document.querySelector('.filter-card[data-filter="all"]');
    if (allCard) allCard.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
    updateTypeCardCounts();
    sortRows();      // default: เรียงผู้ตอบมากที่สุดก่อน
    applyFilter();
});

})();
</script>

<style>
.table-scroll {
    scrollbar-width: thin;
    scrollbar-color: #888 #f1f1f1;
}
.table-scroll::-webkit-scrollbar       { width: 8px; height: 8px; }
.table-scroll::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
.table-scroll::-webkit-scrollbar-thumb:hover { background: #555; }
.table-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 4px; }
</style>

@endsection
