@extends('Layouts.MainLayout')

@section('content')
    <div class="space-y-6">
        {{-- Time Period Section --}}
        <div
            class="bg-[#003366] rounded-lg p-6 flex flex-col md:flex-row items-center justify-between text-white shadow-md">
            <div>
                <h2 class="text-xl font-bold">ช่วงเวลา</h2>
                <p class="text-blue-200 text-sm">เลือกช่วงเวลาเพื่อดูข้อมูลแบบประเมิน</p>
            </div>
            <div class="flex items-center gap-4 mt-4 md:mt-0">
                <div class="flex items-center bg-white rounded-md px-3 py-2">
                    <input type="date" class="text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
                </div>
                <span class="font-bold text-lg">ถึง</span>
                <div class="flex items-center bg-white rounded-md px-3 py-2">
                    <input type="date" class="text-gray-700 bg-transparent border-none focus:ring-0 p-0 text-sm">
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Total Forms --}}
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100 relative overflow-hidden">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">แบบประเมินทั้งหมด</h3>
                        <div class="text-3xl font-bold text-gray-800">1,234</div>
                        <div class="text-green-500 text-sm mt-2 flex items-center">
                            <span>+12% จากเดือนที่แล้ว</span>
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
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">ผู้ตอบแบบประเมิน</h3>
                        <div class="text-3xl font-bold text-gray-800">856</div>
                        <div class="text-green-500 text-sm mt-2 flex items-center">
                            <span>+8% จากเดือนที่แล้ว</span>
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
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100 relative overflow-hidden">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-500 font-medium mb-1">การแจ้งเตือนล่าสุด</h3>
                        <div class="mt-3 flex items-start gap-0">
                            <span class="inline-flex items-center justify-center bg-red-500 text-white rounded-full h-5 w-5 text-xs font-bold">!</span>
                            <p class="text-sm text-red-500">แบบฟอร์ม A ใกล้จะหมดอายุการทำแล้ว</p>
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

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Pie Chart
                const pieCtx = document.getElementById('pieChart').getContext('2d');
                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: ['ดีมาก 45%', 'ดี 35%', 'ปานกลาง 14%', 'พอใช้ 4%', 'ต้องปรับปรุง 1%'],
                        datasets: [{
                            data: [45, 35, 14, 4, 1],
                            backgroundColor: [
                                '#22C55E', // Green-500
                                '#3B82F6', // Blue-500
                                '#F59E0B', // Yellow-500
                                '#EF4444', // Red-500
                                '#7F1D1D'  // Red-900 (Darker)
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle'
                                }
                            }
                        }
                    }
                });

                // Bar Chart
                const barCtx = document.getElementById('barChart').getContext('2d');
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: ['แบบประเมินความพึงพอใจหอสมุด', 'แบบประเมินสาขาขาดแคลน', 'แบบประเมินกิจกรรมสัปดาห์หอสมุด', 'แบบประเมินกิจกรรมการอบรม'],
                        datasets: [{
                            label: 'คะแนนเฉลี่ย (เต็ม 5)',
                            data: [4.8, 4.6, 3.2, 4.2],
                            backgroundColor: [
                                '#10B981', // Emerald
                                '#10B981', // Emerald
                                '#EF4444', // Red
                                '#10B981'  // Emerald
                            ],
                            borderRadius: 4,
                            barThickness: 40
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 5,
                                grid: {
                                    borderDash: [2, 2]
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: true,
                                text: '',
                                font: {
                                    size: 12,
                                    weight: 'normal'
                                },
                                color: '#6B7280'
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection