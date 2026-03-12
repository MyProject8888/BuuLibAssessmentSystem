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
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4 mt-4 md:mt-0">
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
            <div class="bg-white rounded-lg shadow-md p-4 border border-gray-100 flex-1 min-w-[180px] filter-card cursor-pointer" data-filter="pending">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium mb-1">แบบประเมินที่รอดำเนินการ</h3>
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-bold text-gray-800">{{ number_format($pendingFormsCount ?? 0) }}</span>
                            <div class="flex items-center gap-1 text-xs">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-700 font-semibold">รอดำเนิน: {{ number_format($pendingStatusCount ?? 0) }}</span>
                                <span class="text-gray-400">/</span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 font-semibold">แบบร่าง: {{ number_format($draftStatusCount ?? 0) }}</span>
                            </div>
                        </div>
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
                                $level = $notif['level'] ?? 'normal';
                                $formName = $notif['form_name'] ?? 'แบบฟอร์ม';
                                
                                // กำหนดสีตาม level
                                if ($level === 'final') {
                                    // สีแดง - เหลือเวลา 3 ชั่วโมงหรือน้อยกว่า
                                    $textClass = 'text-red-600 font-semibold';
                                    $bgClass = 'bg-red-50';
                                    $displayMessage = $formName . ' ใกล้จะสิ้นสุดการทำแล้ว';
                                } elseif ($level === 'day') {
                                    // สีเหลือง - เหลือเวลา 1 วันหรือน้อยกว่า
                                    $textClass = 'text-yellow-600 font-semibold';
                                    $bgClass = 'bg-yellow-50';
                                    $displayMessage = $formName . ' ใกล้หมดอายุการทำแล้ว';
                                } else {
                                    // สีปกติ
                                    $textClass = 'text-gray-700';
                                    $bgClass = 'bg-gray-50';
                                    $displayMessage = $formName;
                                }
                            @endphp
                            <div id="notificationsRotator" class="flex items-center gap-2 p-2 rounded-lg {{ $bgClass }}">
                                <div id="notifIconContainer" class="flex items-center">
                                    @if($level === 'final')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    @elseif($level === 'day')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p id="notifMessage" class="text-xs {{ $textClass }} line-clamp-2">{{ $displayMessage }}</p>
                                </div>
                            </div>
                            <div class="text-xs text-blue-600 mt-1">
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

        {{-- Pie Chart Section (Hidden by default) --}}
        <div id="chartSection" class="bg-white rounded-lg shadow-md border border-gray-100 p-3 sm:p-4 hidden">
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-base sm:text-lg font-medium text-gray-800">รายการแบบประเมิน</h3>
                <!-- Toggle สลับระหว่างกราฟและตาราง -->
                <div class="flex items-center gap-2 bg-gray-100 rounded-lg px-3 py-2">
                    <!-- Icon ตาราง -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs md:text-sm font-medium text-gray-600 hidden sm:inline">ตาราง</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="viewToggleChart" class="sr-only peer" checked>
                        <div class="w-10 h-5 md:w-11 md:h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 md:after:h-5 md:after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                    </label>
                    <span class="text-xs md:text-sm font-medium text-gray-600 hidden sm:inline">กราฟ</span>
                    <!-- Icon กราฟ Pie -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
            </div>
            <div class="flex flex-col md:flex-row items-center justify-center gap-4 md:gap-8">
                <div class="w-full md:w-1/2 flex justify-center" style="max-width: 300px;">
                    <canvas id="statusPieChart"></canvas>
                </div>
                <div class="w-full md:w-1/2 max-w-md">
                    <div class="space-y-2 sm:space-y-3">
                        <div class="flex items-center gap-2 sm:gap-3 p-2 sm:p-3 bg-green-50 rounded-lg">
                            <div class="w-3 h-3 sm:w-4 sm:h-4 rounded-full bg-green-500 flex-shrink-0"></div>
                            <span class="font-medium text-gray-700 text-sm sm:text-base">แบบประเมินที่ใช้งาน</span>
                            <span class="ml-auto font-bold text-green-600 text-sm sm:text-base">{{ number_format($activeFormsCount ?? 0) }}</span>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2 sm:p-3 bg-yellow-50 rounded-lg">
                            <div class="w-3 h-3 sm:w-4 sm:h-4 rounded-full bg-yellow-500 flex-shrink-0"></div>
                            <span class="font-medium text-gray-700 text-sm sm:text-base">แบบประเมินที่รอดำเนินการ</span>
                            <span class="ml-auto font-bold text-yellow-600 text-sm sm:text-base">{{ number_format($pendingFormsCount ?? 0) }}</span>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2 sm:p-3 bg-red-50 rounded-lg">
                            <div class="w-3 h-3 sm:w-4 sm:h-4 rounded-full bg-red-500 flex-shrink-0"></div>
                            <span class="font-medium text-gray-700 text-sm sm:text-base">แบบประเมินที่สิ้นสุด</span>
                            <span class="ml-auto font-bold text-red-600 text-sm sm:text-base">{{ number_format($inactiveFormsCount ?? 0) }}</span>
                        </div>
                        <div class="flex items-center gap-2 sm:gap-3 p-2 sm:p-3 bg-blue-50 rounded-lg border-2 border-blue-200">
                            <div class="w-3 h-3 sm:w-4 sm:h-4 rounded-full bg-blue-500 flex-shrink-0"></div>
                            <span class="font-medium text-gray-700 text-sm sm:text-base">แบบประเมินทั้งหมด</span>
                            <span class="ml-auto font-bold text-blue-600 text-sm sm:text-base">{{ number_format($totalFormsCount ?? 0) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Forms Table (Default: all forms). Click cards above to filter this table. --}}
        <div id="tableSection" class="bg-white rounded-lg shadow-md border border-gray-100 p-4">
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-medium text-gray-800">รายการแบบประเมิน</h3>
                <!-- Toggle สลับระหว่างกราฟและตาราง -->
                <div class="flex items-center gap-2 bg-gray-100 rounded-lg px-3 py-2">
                    <!-- Icon ตาราง -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs md:text-sm font-medium text-gray-600 hidden sm:inline">ตาราง</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="viewToggle" class="sr-only peer">
                        <div class="w-10 h-5 md:w-11 md:h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 md:after:h-5 md:after:w-5 after:transition-all peer-checked:bg-blue-500"></div>
                    </label>
                    <span class="text-xs md:text-sm font-medium text-gray-600 hidden sm:inline">กราฟ</span>
                    <!-- Icon กราฟ Pie -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
            </div>
            <div class="table-scroll rounded-lg responsive-table-container" style="max-height:320px;">
                <table id="formsTable" class="w-full text-sm text-gray-800 border-collapse">
                    <colgroup>
                        <col style="width:5%;">
                        <col style="width:40%;">
                        <col style="width:10%;">
                        <col style="width:15%;">
                        <col style="width:15%;">
                        <col style="width:15%;">
                    </colgroup>
                    <thead class="text-base text-gray-900 uppercase bg-[#FFD700] border-b border-black sticky top-0 z-10">
                        <tr>
                            <th class="w-12 px-4 py-2 text-center font-bold text-xs">ลำดับ</th>
                            <th class="px-4 py-2 text-left font-bold text-xs">
                                <div class="flex items-center gap-2">
                                    ชื่อ แบบประเมิน
                                    <button id="sortRespondentsBtn" class="text-xs text-gray-700" title="Sort by respondents">⇅</button>
                                </div>
                            </th>
                            <th class="px-4 py-2 text-center font-bold text-xs">ผู้ตอบ</th>
                            <th class="px-4 py-2 text-center font-bold text-xs">สถานะ</th>
                            <th class="px-4 py-2 text-center font-bold text-xs">วันที่เริ่ม</th>
                            <th class="px-4 py-2 text-center font-bold text-xs">วันที่สิ้นสุด</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allForms as $f)
                            @php
                                        $start = $f->Form_start_date;
                                        $end = $f->Form_end_date;
                                        $status = 'unknown';
                                        // Compare dates using Asia/Bangkok date-only to decide "pending"
                                        $nowDate = null;
                                        try {
                                            $nowDate = $now->copy()->setTimezone('Asia/Bangkok')->format('Y-m-d');
                                        } catch (\Exception $e) {
                                            $nowDate = date('Y-m-d');
                                        }

                                    // Determine status with priority: future-start -> pending, expired -> ended,
                                    // otherwise active if Form_status == 1; if not active treat as pending.
                                    if ($start) {
                                        try {
                                            $startDate = $start->copy()->setTimezone('Asia/Bangkok')->format('Y-m-d');
                                        } catch (\Exception $e) {
                                            $startDate = (string) ($start instanceof \Carbon\Carbon ? $start->format('Y-m-d') : date('Y-m-d', strtotime($start)));
                                        }
                                        if ($startDate > $nowDate) {
                                            $status = 'pending';
                                        } elseif ($end && $end->lt($now)) {
                                            $status = 'ended';
                                        } else {
                                            // within period: active only when Form_status == 1, otherwise show pending
                                            $status = ($f->Form_status == 1) ? 'active' : 'pending';
                                        }
                                    } else {
                                        // no start date: expired check first, then active if status==1, otherwise pending
                                        if ($end && $end->lt($now)) {
                                            $status = 'ended';
                                        } else {
                                            $status = ($f->Form_status == 1) ? 'active' : 'pending';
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
                                <tr class="border-b hover:bg-gray-50 cursor-pointer form-row" data-status="{{ $status }}" data-start="{{ $start ? $start->toIso8601String() : '' }}" data-end="{{ $end ? $end->toIso8601String() : '' }}" data-form-id="{{ $f->Form_id }}" data-respondents="{{ $f->responses_count ?? 0 }}" onclick="window.location='{{ route('Form.subdashboard', $f->Form_uuid ?? $f->Form_id) }}'">
                                    <td class="px-4 py-2 text-xs text-center index-cell">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-2 text-xs name-cell">
                                        <span class="form-name-text">{{ $f->Form_name ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-2 text-xs text-center respondents-cell">{{ number_format($f->responses_count ?? 0) }}</td>
                                    <td class="px-4 py-2 text-xs text-center">
                                        @php
                                            $badgeClass = 'bg-gray-100 text-gray-800';
                                            $statusLabel = ucfirst($status);
                                            if ($status === 'active') {
                                                $badgeClass = 'bg-green-100 text-green-800';
                                                $statusLabel = 'ใช้งาน';
                                            } elseif ($status === 'pending') {
                                                $badgeClass = 'bg-yellow-100 text-yellow-800';
                                                $statusLabel = 'รอดำเนินการ';
                                            } elseif ($status === 'ended') {
                                                $badgeClass = 'bg-red-100 text-red-800';
                                                $statusLabel = 'สิ้นสุด';
                                            }
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td class="px-4 py-2 text-xs text-center">{{ $startDisplay }}</td>
                                    <td class="px-4 py-2 text-xs text-center">{{ $endDisplay }}</td>
                            </tr>
                        @endforeach
                        <tr id="emptyStateRow" class="hidden">
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span id="emptyStateMessage">ยังไม่มีแบบประเมิน</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('dashboard.Notify')

    <!-- Chart.js CDN for Pie Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    
    <!-- Toggle View Script (Table/Chart) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const viewToggle = document.getElementById('viewToggle');
            const tableSection = document.getElementById('tableSection');
            const chartSection = document.getElementById('chartSection');
            let pieChart = null;

            // Data from PHP
            const chartData = {
                active: {{ $activeFormsCount ?? 0 }},
                pending: {{ $pendingFormsCount ?? 0 }},
                ended: {{ $inactiveFormsCount ?? 0 }}
            };

            function initPieChart() {
                const ctx = document.getElementById('statusPieChart');
                if (!ctx) return;

                // Destroy existing chart if any
                if (pieChart) {
                    pieChart.destroy();
                }

                pieChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['ใช้งาน', 'รอดำเนินการ', 'สิ้นสุด'],
                        datasets: [{
                            data: [chartData.active, chartData.pending, chartData.ended],
                            backgroundColor: [
                                'rgba(34, 197, 94, 0.8)',   // green
                                'rgba(234, 179, 8, 0.8)',   // yellow
                                'rgba(239, 68, 68, 0.8)'    // red
                            ],
                            borderColor: [
                                'rgba(34, 197, 94, 1)',
                                'rgba(234, 179, 8, 1)',
                                'rgba(239, 68, 68, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false // ซ่อน legend เพราะมี legend แบบ custom อยู่แล้ว
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function toggleView(showChart) {
                if (showChart) {
                    tableSection.classList.add('hidden');
                    chartSection.classList.remove('hidden');
                    // Initialize chart when showing
                    if (!pieChart) {
                        initPieChart();
                    }
                } else {
                    chartSection.classList.add('hidden');
                    tableSection.classList.remove('hidden');
                }
            }

            // Sync both toggles
            const viewToggleChart = document.getElementById('viewToggleChart');

            if (viewToggle) {
                viewToggle.addEventListener('change', function() {
                    toggleView(this.checked);
                    // Sync the other toggle
                    if (viewToggleChart) {
                        viewToggleChart.checked = this.checked;
                    }
                });
            }

            if (viewToggleChart) {
                viewToggleChart.addEventListener('change', function() {
                    toggleView(this.checked);
                    // Sync the other toggle
                    if (viewToggle) {
                        viewToggle.checked = this.checked;
                    }
                });
            }
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const notifications = @json($notifications ?? []);
            if (!notifications || notifications.length === 0) return;
            const total = notifications.length;
            let idx = 0;
            const msgEl = document.getElementById('notifMessage');
            const idxEl = document.getElementById('notifIndex');
            const rotatorEl = document.getElementById('notificationsRotator');
            const iconContainer = document.getElementById('notifIconContainer');

            function show(i) {
                const n = notifications[i];
                if (!n) return;
                
                const formName = n.form_name || 'แบบฟอร์ม';
                const level = n.level || 'normal';
                let displayMessage = formName;
                let textClass = 'text-gray-700';
                let bgClass = 'bg-gray-50';
                let iconHtml = '';

                if (level === 'final') {
                    // สีแดง - เหลือเวลา 3 ชั่วโมงหรือน้อยกว่า
                    textClass = 'text-red-600 font-semibold';
                    bgClass = 'bg-red-50';
                    displayMessage = formName + ' ใกล้จะสิ้นสุดการทำแล้ว';
                    iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>';
                } else if (level === 'day') {
                    // สีเหลือง - เหลือเวลา 1 วันหรือน้อยกว่า
                    textClass = 'text-yellow-600 font-semibold';
                    bgClass = 'bg-yellow-50';
                    displayMessage = formName + ' ใกล้หมดอายุการทำแล้ว';
                    iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
                } else {
                    iconHtml = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>';
                }

                // Update message
                if (msgEl) {
                    msgEl.textContent = displayMessage;
                    msgEl.className = 'text-xs line-clamp-2 ' + textClass;
                }

                // Update background
                if (rotatorEl) {
                    rotatorEl.className = 'flex items-center gap-2 p-2 rounded-lg ' + bgClass;
                }

                // Update icon
                if (iconContainer) {
                    iconContainer.innerHTML = iconHtml;
                }

                // Update index
                if (idxEl) {
                    idxEl.textContent = (i + 1);
                }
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
                        // tie-breaker: name (use .name-cell)
                        const nameAEl = a.querySelector('td.name-cell');
                        const nameBEl = b.querySelector('td.name-cell');
                        const nameA = nameAEl ? nameAEl.textContent.trim() : '';
                        const nameB = nameBEl ? nameBEl.textContent.trim() : '';
                        return nameA.localeCompare(nameB, 'th');
                    }
                    return respondentsDesc ? (rb - ra) : (ra - rb);
                });
                rows.forEach(r => tbody.appendChild(r));
                // Update index numbers after reordering
                Array.from(tbody.querySelectorAll('tr')).forEach((tr, i) => {
                    const idxCell = tr.querySelector('.index-cell');
                    if (idxCell) idxCell.textContent = i + 1;
                });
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

                    const nameEl = row.querySelector('td.name-cell');
                    const name = (nameEl && nameEl.textContent) ? nameEl.textContent.trim().toLowerCase() : '';
                    const searchMatch = !searchTerm || name.indexOf(searchTerm) !== -1;

                    row.style.display = (statusMatch && searchMatch && dateMatch) ? '' : 'none';
                });

                // Re-index visible rows after filtering
                const tbodyEl = document.querySelector('#formsTable tbody');
                const emptyStateRow = document.getElementById('emptyStateRow');
                const emptyStateMessage = document.getElementById('emptyStateMessage');
                
                if (tbodyEl) {
                    let visibleIdx = 0;
                    Array.from(tbodyEl.querySelectorAll('tr.form-row')).forEach(tr => {
                        if (tr.style.display === 'none') return;
                        visibleIdx++;
                        const idxCell = tr.querySelector('.index-cell');
                        if (idxCell) idxCell.textContent = visibleIdx;
                    });
                    
                    // Show/hide empty state based on visible rows
                    if (visibleIdx === 0 && emptyStateRow) {
                        // Set appropriate message based on current filter
                        let message = 'ยังไม่มีแบบประเมิน';
                        if (currentCardFilter === 'pending') {
                            message = 'ยังไม่มีแบบประเมินที่รอดำเนินการ';
                        } else if (currentCardFilter === 'ended') {
                            message = 'ยังไม่มีแบบประเมินที่สิ้นสุด';
                        } else if (currentCardFilter === 'active') {
                            message = 'ยังไม่มีแบบประเมินที่ใช้งาน';
                        } else if (currentCardFilter === 'notify') {
                            message = 'ยังไม่มีการแจ้งเตือน';
                        } else if (searchTerm) {
                            message = 'ไม่พบแบบประเมินที่ตรงกับการค้นหา';
                        }
                        if (emptyStateMessage) emptyStateMessage.textContent = message;
                        emptyStateRow.classList.remove('hidden');
                    } else if (emptyStateRow) {
                        emptyStateRow.classList.add('hidden');
                    }
                }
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

        /* ============= TABLE LAYOUT IMPROVEMENTS ============= */
        /* Optimize table for better visual hierarchy and spacing */
        #formsTable {
            table-layout: auto;
            width: 100%;
            border-spacing: 0;
            background-color: #ffffff;
        }

        /* Header styling */
        #formsTable thead tr {
            background-color: #FFD700;
            border-bottom: 2px solid #333;
        }

        #formsTable thead th {
            padding: 0.75rem 0.9rem;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            vertical-align: middle;
            line-height: 1.2;
            color: #333;
            text-align: center;
            white-space: nowrap;
        }

        /* Name column header - left align */
        #formsTable thead th:nth-child(2) {
            text-align: left;
        }

        /* Row styling */
        #formsTable tbody tr {
            border-bottom: 1px solid #e5e7eb;
            background-color: #ffffff;
            transition: background-color 0.15s ease;
        }

        #formsTable tbody tr:hover {
            background-color: #f9fafb;
        }

        /* Body cell styling */
        #formsTable tbody td {
            padding: 0.65rem 0.9rem;
            font-size: 0.875rem;
            vertical-align: middle;
            color: #1f2937;
        }

        /* Index column - narrow and centered */
        #formsTable .index-cell {
            width: 5%;
            text-align: center;
            font-weight: 600;
            color: #6b7280;
            padding: 0.65rem 0.6rem;
        }

        /* Name column - clean and simple */
        #formsTable .name-cell {
            width: 40%;
            padding: 0.65rem 0.9rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .form-name-text {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Respondents cell */
        #formsTable .respondents-cell {
            width: 10%;
            text-align: center;
            font-weight: 500;
            padding: 0.65rem 0.9rem;
            cursor: default;
        }

        /* Status column */
        #formsTable td:nth-child(4) {
            width: 15%;
            text-align: center;
            padding: 0.65rem 0.9rem;
        }

        /* Date columns */
        #formsTable td:nth-child(5),
        #formsTable td:nth-child(6) {
            width: 15%;
            text-align: left;
            font-size: 0.85rem;
            color: #4b5563;
            padding: 0.65rem 0.9rem;
            white-space: nowrap;
        }

        /* Status badge styling */
        #formsTable .inline-flex {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.4rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
            min-width: 80px;
        }

        /* Make clickable area work correctly */
        .form-row { cursor: pointer; }
        .form-row .index-cell, .form-row .respondents-cell { cursor: default; }

        /* Improve responsive behavior */
        @media (max-width: 1024px) {
            #formsTable .name-cell {
                width: 35%;
            }
            #formsTable td:nth-child(5),
            #formsTable td:nth-child(6) {
                width: 12%;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            #formsTable {
                font-size: 0.8rem;
            }
            #formsTable thead th {
                padding: 0.5rem 0.6rem;
                font-size: 0.7rem;
            }
            #formsTable tbody td {
                padding: 0.5rem 0.6rem;
                font-size: 0.8rem;
            }
            #formsTable .index-cell {
                padding: 0.5rem 0.4rem;
            }
            #formsTable .name-cell {
                width: 35%;
                padding: 0.5rem 0.6rem;
            }
            #formsTable .inline-flex {
                padding: 0.3rem 0.5rem;
                font-size: 0.7rem;
                min-width: auto;
            }
        }
    </style>
@endsection