{{--
    Subdashboard UI ตามภาพตัวอย่าง (BUU LIB)
    - ใช้ Blade template ที่ extends MainLayout (ซึ่งมี sidebar และ header อยู่แล้ว)
    - ส่วน content นี้เป็นเนื้อหาหลัก: กล่องข้อมูล, กราฟ bar/pie, ปุ่ม ฯลฯ
    - ใช้ Tailwind CSS (สมมติว่ามีใน MainLayout หรือโหลดแล้ว)
    - กราฟใช้ Chart.js (CDN)
--}}

@extends('Layouts.MainLayout')

@section('content')
    <div class="space-y-6">
        {{-- ส่วนข้อมูลสรุปแบบประเมิน --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="bg-white rounded-lg p-6 flex flex-col md:flex-row items-center justify-between text-gray-900 shadow-md mb-6 border border-black">
                <div>
                    <h2 class="text-xl font-bold ">{{ isset($surveyName) ? $surveyName : 'ชื่อแบบประเมิน' }}</h2>
                </div>
                <div class="flex space-x-2 mt-4 md:mt-0">
                    <a href="{{ route('Form.list') }}" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-block">กลับ</a>
                    <a href="{{ isset($formId) ? route('Form.users', $formId) : route('user.form') }}" class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors inline-flex"><span class="material-icons mr-1">person</span> ผู้ทำ</a>
                    <button class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"><span class="material-icons mr-1">edit</span> แก้ไข</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="border border-black rounded-lg p-6 text-left">
                    <div class="text-gray-500 text-sm mb-2">จำนวนผู้ทำทั้งหมด</div>
                    <div class="text-2xl font-bold">100 คน</div>
                </div>
                <div class="border border-black rounded-lg p-6 text-left">
                    <div class="text-gray-500 text-sm mb-2">วันที่สร้าง</div>
                    <div class="text-2xl font-bold">10/11/2025</div>
                </div>
                <div class="border border-black rounded-lg p-6 text-left">
                    <div class="text-gray-500 text-sm mb-2">ความภักดีของลูกค้า</div>
                    <div class="text-2xl font-bold">45</div>
                </div>
            </div>
            {{-- ส่วนกราฟ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="border rounded-lg p-4">
                    <div class="font-bold mb-2">คำถาม</div>
                    <div class="relative h-64 w-full">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
                <div class="border rounded-lg p-4">
                    <div class="font-bold mb-2">ความพึงพอใจ</div>
                    <div class="relative h-64 w-full">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- {{-- ส่วนสรุปเพิ่มเติม --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border rounded-lg p-4 text-center">
                    <div class="text-gray-500">จำนวนผู้ตอบคำถาม</div>
                    <div class="text-2xl font-bold">100</div>
                </div>
                <div class="border rounded-lg p-4 text-center">
                    <div class="text-gray-500">จำนวนผู้ตอบ</div>
                    <div class="text-2xl font-bold">100</div>
                </div>
            </div>
        </div>
    </div> -->

    {{-- Material Icons CDN --}}
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // สคริปต์สำหรับสร้างกราฟ (Chart.js)
        // - โหลดเมื่อ DOM พร้อม
        // - ข้อมูลในตัวอย่างเป็นค่า static (hard-coded) เพื่อดีโม
        document.addEventListener('DOMContentLoaded', function () {
            // Bar Chart: คะแนนเฉลี่ยแต่ละหัวข้อ
            const barEl = document.getElementById('barChart');
            if (barEl && barEl.getContext) {
                const barCtx = barEl.getContext('2d');
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ['บริการ', 'คุณภาพ', 'ความรวดเร็ว', 'ราคา', 'สิ่งอำนวยความสะดวก'],
                        datasets: [{
                            label: 'คะแนนเฉลี่ย (เต็ม 5)',
                            data: [4.5, 4.2, 4.0, 3.8, 4.3],
                            backgroundColor: '#3B82F6',
                            borderRadius: 6,
                            barThickness: 36
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, max: 5 }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }

            // Pie Chart: ความพึงพอใจ
            const pieEl = document.getElementById('pieChart');
            if (pieEl && pieEl.getContext) {
                const pieCtx = pieEl.getContext('2d');
                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: ['ดีมาก 45%', 'ดี 35%', 'ปานกลาง 14%', 'พอใช้ 4%', 'ต้องปรับปรุง 1%'],
                        datasets: [{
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
        });
    </script>
@endsection
