@extends('Layouts.MainLayout')

{{--
    ไฟล์ view: หน้า Dashboard
    - ขยายมาจาก `Layouts.MainLayout` (ส่วนหัว/เมนู/โครงหน้า)
    - ส่วน `@section('content')` นี้เป็นเนื้อหาหลักของแดชบอร์ด
--}}

@section('content')
    <!--
        Wrapper `.dashboard-scroll` keeps the dashboard content constrained
        and allows internal scrolling (copying the pattern from Form/Form.blade.php):
        - prevents very tall content from pushing chrome down
        - enables scrollbars for notifications and charts areas
    -->
    <div class="space-y-5">
        {{-- Time Period Section --}}
        {{--
            ส่วนเลือกช่วงเวลา (date pickers)
            - ใช้ input type="date" สำหรับเลือกวันเริ่มต้นและวันสิ้นสุด
            - คลาส `w-36 sm:w-40 md:w-48` ช่วยให้ช่องวันที่ responsive
            - ปัจจุบันยังไม่ได้ผูกกับการกรองข้อมูลฝั่ง server — เป็น UI เท่านั้น
        --}}
        {{-- CHANGES: ปรับ date picker ให้ responsive และ fit กับหน้าเว็บ
             - เพิ่มขนาดคอนเทนเนอร์ของ date picker (`w-36 sm:w-40 md:w-48`) และใส่ `w-full` ให้ input
             - เก็บสคริปต์ Chart.js ไว้ตามเดิมเพื่อให้กราฟแสดงผลเหมือนเดิม
        --}}
        <div class="rounded-lg p-3 flex flex-col md:flex-row items-center justify-between text-white shadow-md" style="background: var(--color-third);">
            <div>
                <h2 class="text-xl font-bold">ช่วงเวลา</h2>
                <p class="text-blue-200 text-sm">เลือกช่วงเวลาเพื่อดูข้อมูลแบบประเมิน</p>
            </div>
            <div class="flex items-center gap-4 mt-4 md:mt-0">
                <!-- Move search to the front -->
                <div class="mr-4 w-full md:w-64 lg:w-80 order-first md:order-none">
                    <div class="relative">
                        <input id="formsSearchInput" type="search" autocomplete="off" placeholder="ค้นหา" class="w-full pl-3 pr-3 py-2 rounded-md border border-gray-200 bg-white text-gray-800 text-sm focus:outline-none focus:ring-1 focus:ring-blue-300" />
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
                        <input id="dateFrom" type="date" class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
                    </div>
                    <span class="font-bold text-lg">ถึง</span>
                    <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
                        <input id="dateTo" type="date" class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        {{--
            การ์ดสถิติแบบสรุป (Total Forms / Respondents / Notifications)
            - ข้อมูลตัวเลขในไฟล์นี้เป็นตัวอย่าง (hard-coded)
            - สามารถแทนที่ด้วยตัวแปร Blade ที่มาจาก Controller (เช่น `$totalFormsCount`)
            - แต่ละการ์ดมีไอคอนและข้อความสั้น ๆ เพื่อสื่อสถานะ/เทรนด์
        --}}
        <div class="flex flex-wrap gap-4">
            {{-- Active Forms (1st card) --}}
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[160px] filter-card cursor-pointer" data-filter="active">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">แบบประเมินที่ใช้งาน</h3>
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($activeFormsCount ?? 0) }}</div>
                    </div>
                    <div class="p-2 bg-green-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Pending Forms (2nd card) - แบบประเมินที่รอดำเนินการ --}}
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[160px] filter-card cursor-pointer" data-filter="pending">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">แบบประเมินที่รอดำเนินการ</h3>
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($pendingFormsCount ?? 0) }}</div>
                    </div>
                    <div class="p-2 bg-yellow-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Inactive/Ended Forms (3rd card) --}}
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[160px] filter-card cursor-pointer" data-filter="ended">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">แบบประเมินที่สิ้นสุด</h3>
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($inactiveFormsCount ?? 0) }}</div>
                    </div>
                    <div class="p-2 bg-gray-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Total Forms (4th card) --}}
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[160px] filter-card cursor-pointer" data-filter="all">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">แบบประเมินทั้งหมด</h3>
                        <div class="text-2xl font-bold text-gray-800">{{ number_format($totalFormsCount ?? 0) }}</div>
                    </div>
                    <div class="p-2 bg-blue-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Notifications Card (5th card) --}}
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[200px] filter-card cursor-pointer" data-filter="notify">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">การแจ้งเตือนล่าสุด</h3>
                        @if(!empty($notifications) && count($notifications) > 0)
                            @php
                                $notif = $notifications[0];
                                $remainingRaw = $notif['remaining'] ?? null;
                                $remainingSec = null;
                                if (is_numeric($remainingRaw)) {
                                    $remainingSec = intval($remainingRaw);
                                } elseif (is_string($remainingRaw) && $remainingRaw !== '') {
                                    $r = $remainingRaw;
                                    if (preg_match('/(\d+)\s*(day|days|วัน)/i', $r, $m)) {
                                        $remainingSec = intval($m[1]) * 86400;
                                    } elseif (preg_match('/(\d+)\s*(h|hr|hrs|hour|hours|ชั่วโมง)/i', $r, $m)) {
                                        $remainingSec = intval($m[1]) * 3600;
                                    } elseif (preg_match('/(\d+)\s*(m|min|minute|minutes|นาที)/i', $r, $m)) {
                                        $remainingSec = intval($m[1]) * 60;
                                    }
                                }

                                $level = 'normal';
                                if ($remainingSec !== null) {
                                    if ($remainingSec <= 3 * 3600) {
                                        $level = 'final'; // red
                                    } elseif ($remainingSec <= 24 * 3600) {
                                        $level = 'day'; // yellow
                                    }
                                }

                                $badgeBg = ($level === 'final') ? 'bg-red-500' : (($level === 'day') ? 'bg-yellow-500' : 'bg-green-500');
                                $textClass = ($level === 'final') ? 'text-red-600' : (($level === 'day') ? 'text-yellow-600' : 'text-gray-800');
                                // Use specified Thai messages for day/final levels; otherwise show form name
                                if ($level === 'final') {
                                    $displayMessage = 'แบบฟอร์มนี้ใกล้จะสิ้นสุดการทำ';
                                } elseif ($level === 'day') {
                                    $displayMessage = 'แบบฟอร์มนี้ใกล้หมดอายุการทำแล้ว';
                                } else {
                                    $displayMessage = $notif['form_name'] ?? 'แบบฟอร์ม';
                                }
                            @endphp
                            <div id="notificationsRotator" class="flex items-center gap-2">
                                <div id="notifIconContainer" class="flex items-center mr-2">
                                    {{-- Single neutral SVG icon (no PNG) --}}
                                    <svg id="notifIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <div>
                                    <p id="notifMessage" class="text-xs {{ $textClass }} line-clamp-1">{{ $displayMessage }}</p>
                                </div>
                            </div>
                            <div class="text-xs text-blue-600">
                                <span id="notifIndex">1</span>/<span id="notifTotal">{{ count($notifications) }}</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-green-500 text-white rounded-full h-5 w-5 text-xs font-bold">✓</span>
                                <p class="text-xs text-gray-600">ไม่มีการแจ้งเตือน</p>
                            </div>
                        @endif
                    </div>
                    <div class="p-2 bg-red-50 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Forms Table (Default: all forms). Click cards above to filter this table. --}}
        <div class="bg-white rounded-lg shadow-md border border-gray-100 p-4">
            <h3 class="text-lg font-medium text-gray-800 mb-3">รายการแบบประเมิน</h3>
            <div class="table-scroll rounded-lg responsive-table-container" style="max-height:320px;">
                <table id="formsTable" class="w-full text-sm text-gray-800 border-collapse">
                    <thead class="text-base text-gray-900 uppercase bg-[#FFD700] border-b border-black sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-2 text-left font-bold text-xs">
                                <div class="flex items-center gap-2">
                                    ชื่อ แบบประเมิน
                                    <button id="sortRespondentsBtn" class="text-xs text-gray-700" title="Sort by respondents">⇅</button>
                                </div>
                            </th>
                            <th class="px-4 py-2 text-left font-bold text-xs">ผู้ตอบ</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">สถานะ</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">วันที่เริ่ม</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">วันที่สิ้นสุด</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allForms as $f)
                            @php
                                    $start = $f->Form_start_date;
                                    $end = $f->Form_end_date;
                                    $status = 'unknown';
                                if ($f->Form_status != 1) {
                                    $status = 'ended';
                                } else {
                                    if ($start && $start->gt($now)) {
                                        $status = 'pending';
                                    } elseif ($end && $end->lt($now)) {
                                        $status = 'ended';
                                    } else {
                                        $status = 'active';
                                    }
                                }
                                    // Prepare Thai Buddhist Era display for dates
                                    $startDisplay = '-';
                                    $endDisplay = '-';
                                    if ($start) {
                                        try {
                                            $s = $start->copy()->setTimezone('Asia/Bangkok');
                                            $startDisplay = $s->locale('th')->translatedFormat('j F') . ' ' . ($s->year + 543) . ' ' . $s->format('H:i');
                                        } catch (\Exception $e) {
                                            $startDisplay = (string) $start;
                                        }
                                    }
                                    if ($end) {
                                        try {
                                            $e = $end->copy()->setTimezone('Asia/Bangkok');
                                            $endDisplay = $e->locale('th')->translatedFormat('j F') . ' ' . ($e->year + 543) . ' ' . $e->format('H:i');
                                        } catch (\Exception $e) {
                                            $endDisplay = (string) $end;
                                        }
                                    }
                            @endphp
                                <tr class="border-b hover:bg-gray-50 cursor-pointer form-row" data-status="{{ $status }}" data-start="{{ $start ? $start->toIso8601String() : '' }}" data-end="{{ $end ? $end->toIso8601String() : '' }}" data-form-id="{{ $f->Form_id }}" data-respondents="0" onclick="window.location='{{ route('Form.subdashboard', $f->Form_id) }}'">
                                    <td class="px-4 py-2 text-xs">{{ $f->Form_name ?? '-' }}</td>
                                    <td class="px-4 py-2 text-xs respondents-cell">-</td>
                                    <td class="px-4 py-2 text-xs">{{ ucfirst($status) }}</td>
                                    <td class="px-4 py-2 text-xs">{{ $startDisplay }}</td>
                                    <td class="px-4 py-2 text-xs">{{ $endDisplay }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('dashboard.Notify')
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notifications = @json($notifications ?? []);
            if (!notifications || notifications.length === 0) return;
            const total = notifications.length;
            let idx = 0;
            const msgEl = document.getElementById('notifMessage');
            const remEl = document.getElementById('notifRemaining');
            const idxEl = document.getElementById('notifIndex');

            function show(i) {
                const n = notifications[i];
                if (!n) return;
                msgEl.textContent = n.message || '';
                remEl.textContent = n.remaining ? ('เหลืออีก ' + n.remaining) : '';
                idxEl.textContent = (i + 1);
            }

            show(0);
            // เปลี่ยนการแจ้งเตือนทุก 10 วินาที
            setInterval(function () {
                idx = (idx + 1) % total;
                show(idx);
            }, 10000);
        });
    </script>
    <script>
        // Poll endpoint to update respondent counts in real-time
        document.addEventListener('DOMContentLoaded', function () {
            const endpoint = '{{ route('dashboard.formResponses') }}';
            const pollInterval = 10000; // 10s

            function updateCounts(data) {
                document.querySelectorAll('.form-row').forEach(row => {
                    const id = row.getAttribute('data-form-id');
                    const cell = row.querySelector('.respondents-cell');
                    const val = (data && data[id]) ? data[id] : 0;
                    if (cell) {
                        cell.textContent = Number(val).toLocaleString();
                    }
                    row.setAttribute('data-respondents', val);
                });
            }

            async function fetchCounts() {
                try {
                    const res = await fetch(endpoint, { credentials: 'same-origin' });
                    if (!res.ok) return;
                    const json = await res.json();
                    updateCounts(json);
                    // Auto-sort after updating counts according to current sort direction
                    applyRespondentSort();
                } catch (e) {
                    console.error('Failed to fetch respondent counts', e);
                }
            }

            // initial fetch and periodic polling
            fetchCounts();
            setInterval(fetchCounts, pollInterval);

            // Sorting by respondents (primary priority). Default: desc (most -> least)
            const sortBtn = document.getElementById('sortRespondentsBtn');
            let respondentsDesc = true; // default: มากไปน้อย

            function applyRespondentSort() {
                const tbody = document.querySelector('#formsTable tbody');
                if (!tbody) return;
                const rows = Array.from(tbody.querySelectorAll('tr'));
                rows.sort((a, b) => {
                    const ra = Number(a.getAttribute('data-respondents') || 0);
                    const rb = Number(b.getAttribute('data-respondents') || 0);
                    if (ra === rb) {
                        // tie-breaker: name
                        return a.querySelector('td').textContent.trim().localeCompare(b.querySelector('td').textContent.trim(), 'th');
                    }
                    return respondentsDesc ? (rb - ra) : (ra - rb);
                });
                rows.forEach(r => tbody.appendChild(r));
            }

            if (sortBtn) {
                sortBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    respondentsDesc = !respondentsDesc;
                    applyRespondentSort();
                });
            }
        });
    </script>
    <script>
        // Cards + Search -> combined table filtering
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.filter-card');
            const rows = Array.from(document.querySelectorAll('.form-row'));
            const searchInput = document.getElementById('formsSearchInput');
            const clearBtn = document.getElementById('clearSearchBtn');

            let currentCardFilter = 'all';
            let searchTerm = '';

            function clearActive() {
                cards.forEach(c => c.classList.remove('ring-2', 'ring-offset-2', 'ring-blue-200'));
            }

            function applyFilters() {
                const dateFromInput = document.getElementById('dateFrom');
                const dateToInput = document.getElementById('dateTo');
                const dateFromVal = dateFromInput && dateFromInput.value ? new Date(dateFromInput.value) : null;
                const dateToVal = dateToInput && dateToInput.value ? new Date(dateToInput.value) : null;

                rows.forEach(row => {
                    const status = row.getAttribute('data-status');
                    const startIso = row.getAttribute('data-start');
                    const endIso = row.getAttribute('data-end');

                    let statusMatch = false;
                    if (currentCardFilter === 'all') statusMatch = true;
                    else if (currentCardFilter === 'active') statusMatch = (status === 'active');
                    else if (currentCardFilter === 'pending') statusMatch = (status === 'pending');
                    else if (currentCardFilter === 'ended') statusMatch = (status === 'ended');
                    else if (currentCardFilter === 'notify') {
                        if (endIso) {
                            const endTs = new Date(endIso).getTime();
                            const diff = (endTs - Date.now())/1000; // seconds
                            statusMatch = diff > 0 && diff <= 24*3600;
                        } else statusMatch = false;
                    }

                    // Date range filter: include rows whose form period overlaps selected range
                    let dateMatch = true;
                    if (dateFromVal || dateToVal) {
                        const rowStart = startIso ? new Date(startIso) : null;
                        const rowEnd = endIso ? new Date(endIso) : null;

                        // treat missing start as -Infinity, missing end as +Infinity
                        const rowStartTs = rowStart ? rowStart.getTime() : -Infinity;
                        const rowEndTs = rowEnd ? rowEnd.getTime() : Infinity;

                        const fromTs = dateFromVal ? dateFromVal.getTime() : -Infinity;
                        // set to end of day for dateTo to include the whole day
                        const toTs = dateToVal ? (new Date(dateToVal.getFullYear(), dateToVal.getMonth(), dateToVal.getDate(), 23, 59, 59)).getTime() : Infinity;

                        // Overlap if rowEnd >= from && rowStart <= to
                        dateMatch = (rowEndTs >= fromTs) && (rowStartTs <= toTs);
                    }

                    const name = (row.querySelector('td') && row.querySelector('td').textContent || '').trim().toLowerCase();
                    const searchMatch = !searchTerm || name.indexOf(searchTerm) !== -1;

                    row.style.display = (statusMatch && searchMatch && dateMatch) ? '' : 'none';
                });
            }

            // Attach click handlers for cards
            cards.forEach(card => {
                card.addEventListener('click', function () {
                    const f = this.getAttribute('data-filter') || 'all';
                    currentCardFilter = f;
                    clearActive();
                    this.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
                    applyFilters();
                });
            });

            // Search input
            if (searchInput) {
                searchInput.addEventListener('input', function (e) {
                    searchTerm = this.value.trim().toLowerCase();
                    applyFilters();
                });
                // Keep text when pressing Enter; prevent accidental form submission
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        // keep cursor and value; explicitly re-apply filters
                        searchTerm = this.value.trim().toLowerCase();
                        applyFilters();
                    }
                });
                // Also trigger filter on page load if input has value
                if (searchInput.value && searchInput.value.trim() !== '') {
                    searchTerm = searchInput.value.trim().toLowerCase();
                }
            }
            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (searchInput) searchInput.value = '';
                    searchTerm = '';
                    applyFilters();
                });
            }

            // Date inputs: apply filters when changed
            const dateFrom = document.getElementById('dateFrom');
            const dateTo = document.getElementById('dateTo');
            if (dateFrom) dateFrom.addEventListener('change', applyFilters);
            if (dateTo) dateTo.addEventListener('change', applyFilters);

            // initial: set default card active and apply filters
            const defaultCard = document.querySelector('.filter-card[data-filter="all"]');
            if (defaultCard) {
                defaultCard.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
            }
            applyFilters();
        });
    </script>
    <style>
        /* Table scroll areas */
        .table-scroll {
            scrollbar-width: thin;
            scrollbar-color: #888 #f1f1f1;
        }
        .table-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .table-scroll::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .table-scroll::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        .table-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        /* Responsive improvements for desktop: keep table layout, truncate long cells and allow horizontal scroll when needed */
        .responsive-table-container {
            /* Allow horizontal scrolling inside the container to avoid page-level overflow */
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            max-width: 100%;
            box-sizing: border-box;
        }

        /* Use fixed table layout so columns are predictable and do not force the page wider
           Define column widths in percentages so the table adapts to desktop widths */
        #formsTable {
            table-layout: fixed;
            width: 100%;
            min-width: 680px; /* allow some horizontal scroll on very small screens */
        }

        #formsTable th,
        #formsTable td {
            overflow: hidden;
            text-overflow: ellipsis;
            padding: 0.35rem 0.6rem; /* reduce horizontal padding to tighten columns */
        }

        /* Reduce gap specifically between first (name) and second (respondents) columns */
        #formsTable th:first-child, #formsTable td:first-child { padding-right: 0.4rem; }
        #formsTable th:nth-child(2), #formsTable td:nth-child(2) { padding-left: 0.25rem; text-align: left; }

        /* Column width distribution for desktop/tablet */
        @media (min-width: 768px) {
            #formsTable th:first-child, #formsTable td:first-child { width: 50%; }
            #formsTable th:nth-child(2), #formsTable td:nth-child(2) { width: 12%; }
            #formsTable th:nth-child(3), #formsTable td:nth-child(3) { width: 12%; }
            #formsTable th:nth-child(4), #formsTable td:nth-child(4) { width: 13%; }
            #formsTable th:nth-child(5), #formsTable td:nth-child(5) { width: 13%; }
            #formsTable th, #formsTable td { white-space: nowrap; }
        }

        /* On small screens allow wrapping and horizontal scroll as needed */
        @media (max-width: 767px) {
            #formsTable {
                table-layout: auto;
            }
            #formsTable th, #formsTable td {
                white-space: normal;
                word-break: break-word;
            }
        }
    </style>
@endsection