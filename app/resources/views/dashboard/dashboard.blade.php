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
                <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
                    <input type="date" class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
                </div>
                <span class="font-bold text-lg">ถึง</span>
                <div class="flex items-center bg-white rounded-md px-3 py-2 w-36 sm:w-40 md:w-48">
                    <input type="date" class="w-full text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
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
                            <div id="notificationsRotator" class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-red-500 text-white rounded-full h-5 w-5 text-xs font-bold">!</span>
                                <div>
                                    <p id="notifMessage" class="text-xs text-red-500 line-clamp-1">{{ $notifications[0]['message'] ?? '' }}</p>
                                    <p id="notifRemaining" class="text-xs text-gray-400">{{ $notifications[0]['remaining'] ?? '' }}</p>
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
            <div class="rounded-lg overflow-auto" style="max-height:60vh;">
                <table id="formsTable" class="w-full text-sm text-gray-800 border-collapse">
                    <thead style="background-color: var(--color-primary);" class="sticky top-0">
                        <tr>
                            <th class="px-4 py-2 text-left font-bold text-xs">ชื่อ แบบประเมิน</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">สถานะ</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">วันที่เริ่ม</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">วันที่สิ้นสุด</th>
                            <th class="w-20 px-4 py-2 text-center font-bold text-xs">จำนวน</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allForms as $f)
                            @php
                                $start = $f->Form_start_date ? \Carbon\Carbon::parse($f->Form_start_date) : null;
                                $end = $f->Form_end_date ? \Carbon\Carbon::parse($f->Form_end_date) : null;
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
                            @endphp
                            <tr class="border-b hover:bg-gray-50 cursor-pointer form-row" data-status="{{ $status }}" data-end="{{ $end ? $end->toIso8601String() : '' }}" onclick="window.location='{{ route('Form.subdashboard', $f->Form_id) }}'">
                                <td class="px-4 py-2 text-xs">{{ $f->Form_name ?? '-' }}</td>
                                <td class="px-4 py-2 text-xs">{{ ucfirst($status) }}</td>
                                <td class="px-4 py-2 text-xs">{{ $start ? $start->format('m/d/Y') : '-' }}</td>
                                <td class="px-4 py-2 text-xs">{{ $end ? $end->format('m/d/Y') : '-' }}</td>
                                <td class="px-4 py-2 text-center text-xs">{{ number_format($f->Form_view_count ?? 0) }}</td>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inactiveForms as $iform)
                                <tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('Form.subdashboard', $iform->Form_id) }}'">
                                    <td class="px-4 py-2 text-xs">{{ $iform->Form_name ?? '-' }}</td>
                                    <td class="px-4 py-2 text-xs">{{ $iform->Form_start_date ? \Carbon\Carbon::parse($iform->Form_start_date)->format('m/d/Y') : '-' }}</td>
                                    <td class="px-4 py-2 text-xs">{{ $iform->Form_end_date ? \Carbon\Carbon::parse($iform->Form_end_date)->format('m/d/Y') : '-' }}</td>
                                    <td class="px-4 py-2 text-center text-xs">{{ number_format($iform->Form_view_count ?? 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500 text-xs">ไม่มีแบบประเมินที่สิ้นสุด/ไม่ใช้งาน</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('dashboard.Notify')
    
    {{-- Top 5 Forms by Responses --}}
        <div class="mt-6 bg-white rounded-lg shadow-md border border-gray-100 p-6">
        <h3 class="text-lg font-medium text-gray-800 mb-4">Top 5 แบบประเมิน (ผู้ตอบมากที่สุด)</h3>
        <div>
            <table class="w-full text-sm text-gray-800 border-collapse">
                <thead style="background-color: var(--color-primary);">
                    <tr>
                        <th class="px-6 py-3 text-left font-bold">ชื่อ แบบประเมิน</th>
                        <th class="px-6 py-3 text-left font-bold">จำนวนผู้ตอบ</th>
                        <th class="px-6 py-3 text-left font-bold">วันที่เริ่ม</th>
                        <th class="px-6 py-3 text-left font-bold">วันที่สิ้นสุด</th>
                    </tr>
                </thead>
                <tbody id="topFormsBody">
                    @forelse($topForms as $t)
                        <tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('Form.subdashboard', $t->Form_id ?? $t->Form_id) }}'">
                            <td class="px-6 py-3">{{ $t->Form_name ?? '-' }}</td>
                            <td class="px-6 py-3">{{ number_format($t->responses_count ?? 0) }}</td>
                            <td class="px-6 py-3">{{ $t->Form_start_date ? \Carbon\Carbon::parse($t->Form_start_date)->format('m/d/Y') : '-' }}</td>
                            <td class="px-6 py-3">{{ $t->Form_end_date ? \Carbon\Carbon::parse($t->Form_end_date)->format('m/d/Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">ไม่มีข้อมูลแบบประเมิน</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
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
        // Cards -> table filtering
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.filter-card');
            const rows = document.querySelectorAll('.form-row');
            const nowTs = new Date().getTime();

            function clearActive() {
                cards.forEach(c => c.classList.remove('ring-2', 'ring-offset-2', 'ring-blue-200'));
            }

            function showFilter(filter) {
                rows.forEach(row => {
                    const status = row.getAttribute('data-status');
                    const endIso = row.getAttribute('data-end');
                    let show = false;
                    if (filter === 'all') show = true;
                    else if (filter === 'active') show = (status === 'active');
                    else if (filter === 'pending') show = (status === 'pending');
                    else if (filter === 'ended') show = (status === 'ended');
                    else if (filter === 'notify') {
                        // notify = forms closing within 24 hours (<=24h && >0)
                        if (endIso) {
                            const endTs = new Date(endIso).getTime();
                            const diff = (endTs - Date.now())/1000; // seconds
                            show = diff > 0 && diff <= 24*3600;
                        } else show = false;
                    }

                    row.style.display = show ? '' : 'none';
                });
            }

            // Attach click handlers
            cards.forEach(card => {
                card.addEventListener('click', function () {
                    const f = this.getAttribute('data-filter') || 'all';
                    clearActive();
                    this.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
                    showFilter(f);
                });
            });

            // initial: show all
            const defaultCard = document.querySelector('.filter-card[data-filter="all"]');
            if (defaultCard) {
                defaultCard.classList.add('ring-2', 'ring-offset-2', 'ring-blue-200');
            }
            showFilter('all');
        });
    </script>
    <style>
        /* Table scroll areas */
        .overflow-auto {
            scrollbar-width: thin;
        }
        .overflow-auto::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .overflow-auto::-webkit-scrollbar-thumb {
            background: rgba(0,0,0,0.2);
            border-radius: 6px;
        }
        .overflow-auto::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.05);
        }
    </style>
@endsection