@extends('Layouts.MainLayout')

{{--
    ไฟล์ view: หน้า Dashboard
    - ขยายมาจาก `Layouts.MainLayout` (ส่วนหัว/เมนู/โครงหน้า)
    - ส่วน `@section('content')` นี้เป็นเนื้อหาหลักของแดชบอร์ด
--}}

@section('content')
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
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Total Forms --}}
            {{-- การ์ดแสดงจำนวนแบบประเมินทั้งหมด (ตัวอย่างแสดง 1,234) --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100 relative overflow-hidden">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">แบบประเมินทั้งหมด</h3>
                        <div class="text-3xl font-bold text-gray-800">{{ number_format($totalFormsCount ?? 0) }}</div>
                        <div class="text-green-500 text-sm mt-2 flex items-center">
                            <!-- <span>+12% จากเดือนที่แล้ว</span> -->
                        </div>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Respondents --}}
            {{-- การ์ดแสดงจำนวนผู้ตอบแบบประเมิน (ตัวอย่างแสดง 856) --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">ผู้ตอบแบบประเมิน</h3>
                        <div class="text-3xl font-bold text-gray-800">{{ number_format($totalRespondentsCount ?? 0) }}</div>
                        <div class="text-green-500 text-sm mt-2 flex items-center">
                            <!-- <span>+8% จากเดือนที่แล้ว</span> -->
                        </div>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Notifications --}}
            {{-- การ์ดแสดงการแจ้งเตือนล่าสุด (ข้อความเตือนแสดงตัวอย่าง) --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100 relative overflow-hidden">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">การแจ้งเตือนล่าสุด</h3>
                        <div class="mt-3">
                            @if(!empty($primaryNotification))
                                <div class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center bg-red-500 text-white rounded-full h-6 w-6 text-xs font-bold">!</span>
                                    <div>
                                        <p class="text-sm text-red-500">{{ $primaryNotification['message'] }}</p>
                                        <p class="text-xs text-gray-400">เหลืออีก {{ $primaryNotification['remaining'] }}</p>
                                    </div>
                                </div>
                                @if(!empty($moreNotificationsCount) && $moreNotificationsCount > 0)
                                    <div class="mt-2">
                                        <button id="openNotificationsModal" class="text-sm text-blue-600 hover:underline">ดูอีก {{ $moreNotificationsCount }} รายการ</button>
                                    </div>
                                @endif
                            @else
                                <div class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center bg-green-500 text-white rounded-full h-5 w-5 text-xs font-bold">✓</span>
                                    <p class="text-sm text-gray-600">ไม่มีการแจ้งเตือนล่าสุด</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="p-3 bg-red-50 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        {{--
            ส่วนกราฟ: แบ่งเป็น Pie Chart และ Bar Chart
            - ใช้ `<canvas>` เป็นจุดที่ Chart.js จะ render กราฟ
            - ข้อมูลในกราฟถูกกำหนดเป็นค่าแบบ hard-coded ในสคริปต์ด้านล่าง
            - หากต้องการข้อมูลจริง ให้ส่งตัวแปรจาก Controller แล้วใช้ Blade/JSON แทน
        --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Pie Chart --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                <h3 class="text-lg font-medium text-gray-800 mb-6">การกระจายของผลการประเมิน</h3>
                <div class="relative h-64 w-full flex justify-center">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

            {{-- Bar Chart --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                <h3 class="text-lg font-medium text-gray-800 mb-6">คะแนนเฉลี่ยตามหมวดหมู่</h3>
                <div class="relative h-64 w-full">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @include('dashboard.Notify')

    <!-- Floating scroll buttons for charts -->
    <div class="fixed right-4 bottom-24 flex flex-col gap-2 z-40">
        <button id="scrollUpBtn" class="bg-white p-2 rounded shadow text-gray-700">▲</button>
        <button id="scrollDownBtn" class="bg-white p-2 rounded shadow text-gray-700">▼</button>
    </div>

    <script>
        // สคริปต์สำหรับสร้างกราฟ (Chart.js)
        // - โหลดจาก CDN ข้างบน
        // - แสดงผลเมื่อ DOM พร้อม (DOMContentLoaded)
        // - ข้อมูลในตัวอย่างนี้เป็นค่า static (hard-coded) เพื่อดีโม
        document.addEventListener('DOMContentLoaded', function () {
            // Pie Chart: แสดงการกระจายของผลการประเมิน
            const pieEl = document.getElementById('pieChart');
            if (pieEl && pieEl.getContext) {
                const pieCtx = pieEl.getContext('2d');
                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        // labels: ชื่อแต่ละช่องของพาย
                        labels: ['ดีมาก 45%', 'ดี 35%', 'ปานกลาง 14%', 'พอใช้ 4%', 'ต้องปรับปรุง 1%'],
                        datasets: [{
                            // data: ค่าสัดส่วนของแต่ละกลุ่ม
                            data: [45, 35, 14, 4, 1],
                            backgroundColor: ['#22C55E', '#3B82F6', '#F59E0B', '#EF4444', '#7F1D1D'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right', labels: { usePointStyle: true, pointStyle: 'circle' } }
                        }
                    }
                });
            }

            // Bar Chart: แสดงคะแนนเฉลี่ยตามหมวดหมู่
            const barEl = document.getElementById('barChart');
            if (barEl && barEl.getContext) {
                const barCtx = barEl.getContext('2d');
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        // labels: ชื่อหมวดหมู่แต่ละแท่ง
                        labels: ['แบบประเมินความพึงพอใจหอสมุด', 'แบบประเมินสาขาขาดแคลน', 'แบบประเมินกิจกรรมสัปดาห์หอสมุด', 'แบบประเมินกิจกรรมการอบรม'],
                        datasets: [{
                            // data: ค่าเฉลี่ยสำหรับแต่ละหมวด (full 5)
                            label: 'คะแนนเฉลี่ย (เต็ม 5)',
                            data: [4.8, 4.6, 3.2, 4.2],
                            backgroundColor: ['#10B981', '#10B981', '#EF4444', '#10B981'],
                            borderRadius: 4,
                            barThickness: 40
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, max: 5, grid: { borderDash: [2, 2] } },
                            x: { grid: { display: false } }
                        },
                        plugins: { legend: { display: false }, title: { display: true, text: '', font: { size: 12, weight: 'normal' }, color: '#6B7280' } }
                    }
                });
            }

            // Modal toggle for notifications
            const modal = document.getElementById('notificationsModal');
            const openBtn = document.getElementById('openNotificationsModal');
            const closeBtn = document.getElementById('closeNotificationsModal');
            if (openBtn) {
                openBtn.addEventListener('click', function () {
                    if (modal) modal.classList.remove('hidden');
                });
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    if (modal) modal.classList.add('hidden');
                });
            }

            // Floating scroll buttons behaviour
            const chartsGrid = document.querySelector('.grid.grid-cols-1.lg\:grid-cols-2');
            const scrollUpBtn = document.getElementById('scrollUpBtn');
            const scrollDownBtn = document.getElementById('scrollDownBtn');
            if (scrollUpBtn && scrollDownBtn && chartsGrid) {
                scrollUpBtn.addEventListener('click', function () {
                    chartsGrid.scrollBy({ top: -200, behavior: 'smooth' });
                });
                scrollDownBtn.addEventListener('click', function () {
                    chartsGrid.scrollBy({ top: 200, behavior: 'smooth' });
                });
            }
        });
    </script>
    {{-- CHANGES: ย้ายสคริปต์ Chart.js มาเป็น inline ใน view นี้แทนการใช้ @push เพื่อไม่ต้องแก้ MainLayout --}}
@endsection