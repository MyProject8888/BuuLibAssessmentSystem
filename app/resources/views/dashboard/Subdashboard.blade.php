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
        <div>
            <div
                class="rounded-lg p-6 flex flex-col md:flex-row items-center justify-between text-gray-900 shadow-md mb-6 border border-black"
                style="background-color: var(--color-third);">
                <div>
                    @php
                        $currentUser = auth()->user();
                        $currentUserRole = $currentUser && $currentUser->role ? $currentUser->role->Role_name : null;
                        $formOwnerRole = $form && $form->user && $form->user->role ? $form->user->role->Role_name : null;

                        // permission logic:
                        // - Super Admin: can edit any subdashboard
                        // - Admin: can edit only subdashboards they created (and cannot edit Super Admin's)
                        $canEdit = false;
                        if ($currentUserRole === 'Super Admin') {
                            $canEdit = true;
                        } elseif ($currentUserRole === 'Admin') {
                            if ($form && $form->User_id === ($currentUser->User_id ?? null) && $formOwnerRole !== 'Super Admin') {
                                $canEdit = true;
                            }
                        }

                        // If there is at least one respondent, lock editing for everyone
                        $lockedByResponses = isset($respondents) && ((int)$respondents) > 0;
                        if ($lockedByResponses) {
                            $canEdit = false;
                        }
                    @endphp
                    <h2 class="text-xl font-bold text-white">{{ isset($surveyName) ? $surveyName : 'ชื่อแบบประเมิน' }}</h2>
                </div>
                <div class="flex space-x-2 mt-4 md:mt-0">
                    <a href="{{ route('Form.list') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-block"
                        style="background-color: var(--color-primary);">กลับ</a>
                    <a href="{{ isset($formUuid) ? route('Form.users', $formUuid) : route('user.form') }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors inline-flex"
                        style="background-color: var(--color-primary);"><span
                            class="material-icons mr-1">person</span> ผู้ทำ</a>
                    @if($canEdit)
                        @php
                            $uuidForEdit = null;
                            if (isset($form) && !empty($form->Form_uuid)) {
                                $uuidForEdit = $form->Form_uuid;
                            } elseif (isset($formUuid) && !empty($formUuid)) {
                                $uuidForEdit = $formUuid;
                            }
                            $editUrl = $uuidForEdit ? route('Form.edit', $uuidForEdit) : null;
                        @endphp
                        @if($editUrl)
                            <a href="{{ $editUrl }}"
                                class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                                style="background-color: var(--color-primary);"><span class="material-icons mr-1">edit</span> แก้ไข</a>
                        @else
                            <button disabled
                                class="px-4 py-2 border border-gray-300 rounded-lg font-semibold flex items-center transition-colors opacity-50 cursor-not-allowed"
                                style="background-color: var(--color-primary);"><span class="material-icons mr-1">edit</span> แก้ไข</button>
                        @endif
                    @else
                        <button id="editDeniedBtn"
                            class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                            style="background-color: var(--color-primary);"
                            data-current-role="{{ $currentUserRole }}" data-owner-role="{{ $formOwnerRole }}" data-locked-by-responses="{{ $lockedByResponses ? 'true' : 'false' }}"><span
                                class="material-icons mr-1">edit</span> แก้ไข</button>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="border border-black rounded-lg p-6 text-left bg-white">
                    <div class="text-gray-500 text-sm mb-2">จำนวนผู้ทำทั้งหมด</div>
                    <div class="text-2xl font-bold">{{ $respondents ?? 0 }} / {{ $quota ?? 100 }} คน</div>
                </div>
                <div class="bg-white border border-black rounded-lg p-6 text-left ">
                    <div class="text-gray-500 text-sm mb-2">วันที่ปิด</div>
                    <div class="text-2xl font-bold">{{ $createdDate ?? '-' }}</div>
                </div>
                <div class="bg-white border border-black rounded-lg p-6 text-left">
                    <div class="text-gray-500 text-sm mb-2">ความภักดีของลูกค้า</div>
                    <div class="text-2xl font-bold">45</div>
                </div>
            </div>
            {{-- ส่วนกราฟ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-white border rounded-lg p-4">
                    <div class="font-bold mb-2">คำถาม</div>
                    <div class="relative h-64 w-full">
                        <!-- ApexCharts will render a column (bar) chart into this element -->
                        <div id="apex-column" class="h-full"></div>
                    </div>
                </div>

                <div class="bg-white border rounded-lg p-4">
                    <div class="font-bold mb-2">ความพึงพอใจ</div>
                    <div class="relative h-64 w-full">
                        <!-- ApexCharts will render a pie chart into this element -->
                        <div id="apex-pie" class="h-full"></div>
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

            {{--
        Charts setup (Flowbite + Chart.js)

        Goal: render charts without using remote CDNs. Use the project's local bundle instead.

        Recommended installation (project root):
        1) Install Chart.js and Flowbite Charts (wrapper) and Flowbite:
           npm install chart.js flowbite flowbite-charts --save

        2) Import in your main JS entry (for Laravel Vite / Mix):
           // resources/js/app.js
           import 'flowbite';
           import 'flowbite/dist/flowbite.js';
           import 'flowbite-charts'; // integrates Chart.js with Flowbite components
           import Chart from 'chart.js/auto';

        3) Rebuild your assets (Vite / Mix):
           npm run dev    # or npm run build for production

        Notes:
        - Flowbite Charts is a small wrapper that uses Chart.js. Here we still create Chart.js charts,
          but by installing packages locally and bundling them, there is no CDN usage.
        - If your project already bundles Chart.js, the code below will find `Chart` on window and render.

        What each section does:
        - The controller prepares `barLabels`, `barData`, `pieLabels`, `pieData` from DB.
        - The JS below reads those variables and creates a Column (bar) chart and a Pie chart.
        - No CSS changes are made here.
    --}}

            <script>
                // Initialize charts using locally-bundled ApexCharts.
                // Data arrays are prepared in the controller and injected below.
                document.addEventListener('DOMContentLoaded', function() {
                    const barLabels = {!! json_encode($barLabels ?? []) !!};
                    const barData = {!! json_encode($barData ?? []) !!};
                    const pieLabels = {!! json_encode($pieLabels ?? []) !!};
                    const pieData = {!! json_encode($pieData ?? []) !!};

                    if (typeof ApexCharts === 'undefined') {
                        console.warn('ApexCharts is not available on window. Ensure assets are built and `window.ApexCharts = ApexCharts` is set in resources/js/app.js');
                        return;
                    }

                    // Column (bar) chart for questions
                    const columnOptions = {
                        chart: {
                            type: 'bar',
                            height: '100%'
                        },
                        series: [{
                            name: 'จำนวน',
                            data: barData
                        }],
                        plotOptions: {
                            bar: {
                                borderRadius: 6,
                                horizontal: false,
                                columnWidth: '55%'
                            }
                        },
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: barLabels
                        },
                        yaxis: {
                            forceNiceScale: true
                        },
                        tooltip: {
                            enabled: true
                        }
                    };

                    const columnEl = document.querySelector('#apex-column');
                    if (columnEl) {
                        const columnChart = new ApexCharts(columnEl, columnOptions);
                        columnChart.render();
                    } else {
                        console.warn('Apex column container not found (#apex-column)');
                    }

                    // Pie (donut) chart for satisfaction
                    const pieOptions = {
                        chart: {
                            type: 'donut',
                            height: '100%'
                        },
                        series: pieData,
                        labels: pieLabels,
                        legend: {
                            position: 'right'
                        },
                        responsive: [{
                            breakpoint: 640,
                            options: {
                                legend: { position: 'bottom' }
                            }
                        }]
                    };

                    const pieEl = document.querySelector('#apex-pie');
                    if (pieEl) {
                        const pieChart = new ApexCharts(pieEl, pieOptions);
                        pieChart.render();
                    } else {
                        console.warn('Apex pie container not found (#apex-pie)');
                    }
                });
            </script>
            <!-- SweetAlert2 (CDN fallback) -->
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                // Handle denied edit clicks and show popup when Admin attempts to edit Super Admin's form
                document.addEventListener('DOMContentLoaded', function() {
                    const deniedBtn = document.getElementById('editDeniedBtn');
                    if (!deniedBtn) return;

                    deniedBtn.addEventListener('click', function(e) {
                        const currentRole = this.dataset.currentRole || '';
                        const ownerRole = this.dataset.ownerRole || '';
                        const lockedByResponses = this.dataset.lockedByResponses === 'true';

                        // If locked by responses, show the specific message for any role
                        if (lockedByResponses) {
                            Swal.fire({
                                icon: 'error',
                                title: 'ไม่สามารถแก้ไขได้',
                                text: 'ไม่สามารถแก้ไขได้ เนื่องจากมีคนทำแบบประเมินแล้ว',
                                confirmButtonText: 'รับทราบ'
                            });
                            return;
                        }

                        // If current user is Admin and owner is Super Admin -> show blocked popup
                        if (currentRole === 'Admin' && ownerRole === 'Super Admin') {
                            Swal.fire({
                                icon: 'error',
                                title: 'ไม่อนุญาต',
                                text: 'คุณไม่มีสิทธ์การแก้ไขนี้',
                                confirmButtonText: 'รับทราบ'
                            });
                            return;
                        }

                        // Generic fallback for other denied cases
                        Swal.fire({
                            icon: 'warning',
                            title: 'ไม่สามารถแก้ไข',
                            text: 'คุณไม่มีสิทธิ์แก้ไขรายการนี้',
                            confirmButtonText: 'รับทราบ'
                        });
                    });
                });
            </script>
        @endsection
