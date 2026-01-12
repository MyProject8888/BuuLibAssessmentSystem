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
                        style="background-color: var(--color-primary);"><i data-lucide="user" class="w-4 h-4 mr-1"></i> ผู้ทำ</a>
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
                                style="background-color: var(--color-primary);"><i data-lucide="pencil" class="w-4 h-4 mr-1"></i> แก้ไข</a>
                        @else
                            <button disabled
                                class="px-4 py-2 border border-gray-300 rounded-lg font-semibold flex items-center transition-colors opacity-50 cursor-not-allowed"
                                style="background-color: var(--color-primary);"><i data-lucide="pencil" class="w-4 h-4 mr-1"></i> แก้ไข</button>
                        @endif
                    @else
                        <button id="editDeniedBtn"
                            class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                            style="background-color: var(--color-primary);"
                            data-current-role="{{ $currentUserRole }}" data-owner-role="{{ $formOwnerRole }}" data-locked-by-responses="{{ $lockedByResponses ? 'true' : 'false' }}"><i data-lucide="pencil" class="w-4 h-4 mr-1"></i> แก้ไข</button>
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
                    <div class="text-gray-500 text-sm mb-2">อัตราการตอบกลับ</div>
                    <div class="text-2xl font-bold">{{ isset($responseRate) ? $responseRate : 0 }}%</div>
                </div>
            </div>
            {{-- ส่วนกราฟ --}}
            <div class="grid grid-cols-1 md:grid-cols-1 gap-4 mb-6">
                <div class="bg-white border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="font-bold">รายงานคำตอบ (Pie chart)</div>
                        <select id="chartQuestionSelect" class="form-control w-56">
                            <option>โหลดคำถาม...</option>
                        </select>
                    </div>
                    <div class="relative h-64 w-full">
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

            {{-- Lucide icons are already loaded from MainLayout --}}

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
                // Fetch questions + chart data from server and render pie chart
                document.addEventListener('DOMContentLoaded', function() {
                    const pieEl = document.querySelector('#apex-pie');
                    const selectEl = document.getElementById('chartQuestionSelect');
                    const graphUrl = '{{ route('Form.subdashboard.graph', $formUuid ?? '') }}';

                    if (typeof ApexCharts === 'undefined') {
                        console.warn('ApexCharts is not available on window. Build assets to include it.');
                        return;
                    }

                    let currentChart = null;

                    function renderPie(labels, data) {
                        const options = {
                            chart: { type: 'donut', height: '100%' },
                            series: data,
                            labels: labels,
                            legend: { position: 'right' },
                            responsive: [{ breakpoint: 640, options: { legend: { position: 'bottom' } } }]
                        };

                        if (currentChart) {
                            try { currentChart.destroy(); } catch (e) {}
                        }
                        currentChart = new ApexCharts(pieEl, options);
                        currentChart.render();
                    }

                    function loadGraph(questionId = null) {
                        const url = questionId ? (graphUrl + '?questionId=' + encodeURIComponent(questionId)) : graphUrl;
                        fetch(url, { credentials: 'same-origin' })
                            .then(r => r.json())
                            .then(json => {
                                if (json.questions && json.questions.length) {
                                    // populate select if empty
                                    if (selectEl.options.length <= 1) {
                                        selectEl.innerHTML = '';
                                        json.questions.forEach(q => {
                                            const opt = document.createElement('option');
                                            opt.value = q.id;
                                            opt.textContent = q.label + ' (' + q.type + ')';
                                            selectEl.appendChild(opt);
                                        });
                                    }

                                    const chartData = json.chart || { labels: [], data: [] };
                                    renderPie(chartData.labels || [], chartData.data || []);
                                } else {
                                    selectEl.innerHTML = '<option>ไม่มีคำถามที่สรุปได้</option>';
                                    renderPie([], []);
                                }
                            })
                            .catch(err => {
                                console.error('Failed to load graph:', err);
                            });
                    }

                    selectEl.addEventListener('change', function() {
                        loadGraph(this.value);
                    });

                    // initial load
                    loadGraph();
                });
            </script>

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
                            showModal('ไม่สามารถแก้ไขได้', 'ไม่สามารถแก้ไขได้ เนื่องจากมีคนทำแบบประเมินแล้ว', 'danger');
                            return;
                        }

                        // If current user is Admin and owner is Super Admin -> show blocked popup
                        if (currentRole === 'Admin' && ownerRole === 'Super Admin') {
                            showModal('ไม่อนุญาต', 'คุณไม่มีสิทธ์การแก้ไขนี้', 'danger');
                            return;
                        }

                        // Generic fallback for other denied cases
                        showModal('ไม่สามารถแก้ไข', 'คุณไม่มีสิทธิ์แก้ไขรายการนี้', 'warning');
                    });
                });
            </script>
            
            <!-- Modal markup: centered popup (used instead of inline alerts) -->
            <div id="popup-modal" tabindex="-1" class="hidden flex overflow-y-auto overflow-x-hidden fixed inset-0 z-50 items-center justify-center p-4">
                <div id="popup-backdrop" class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
                <div class="relative p-4 w-full max-w-lg max-h-full z-50">
                    <div class="relative bg-white border border-default rounded-lg shadow-2xl p-6 md:p-8 ring-1 ring-black/10">
                            <button type="button" class="absolute top-3 end-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-full text-sm w-9 h-9 inline-flex justify-center items-center" data-modal-hide="popup-modal">
                                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        <div class="p-4 md:p-5 text-center">
                            <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <h3 id="popup-modal-title" class="mb-4 text-lg font-semibold text-gray-900"></h3>
                            <p id="popup-modal-message" class="mb-6 text-body text-gray-700"></p>
                            <div class="flex items-center space-x-4 justify-center">
                                <button data-modal-hide="popup-modal" type="button" class="text-white bg-red-600 box-border border border-transparent hover:bg-red-700 focus:ring-4 focus:ring-red-300 shadow font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                ตกลง
                                </button>
                                <button data-modal-hide="popup-modal" type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">ปิด</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Simple modal helper for this view
                function showModal(title, message, type) {
                    const modal = document.getElementById('popup-modal');
                    if (!modal) return;
                    const backdrop = document.getElementById('popup-backdrop');
                    const t = document.getElementById('popup-modal-title');
                    const m = document.getElementById('popup-modal-message');
                    if (t) t.textContent = title || '';
                    if (m) m.textContent = message || '';

                    // show
                    modal.classList.remove('hidden');

                    // trap focus briefly (basic)
                    const focusable = modal.querySelector('button, [href], input, select, textarea');
                    if (focusable) focusable.focus();

                    // hide when clicking elements with data-modal-hide
                    modal.querySelectorAll('[data-modal-hide]').forEach(btn => {
                        btn.addEventListener('click', function handler() {
                            modal.classList.add('hidden');
                            btn.removeEventListener('click', handler);
                        });
                    });

                    // hide when clicking on backdrop
                    if (backdrop) {
                        backdrop.addEventListener('click', function handler() {
                            modal.classList.add('hidden');
                            backdrop.removeEventListener('click', handler);
                        });
                    }
                }
            </script>
            <script>
                // Initialize Lucide icons
                document.addEventListener('DOMContentLoaded', function() {
                    if (typeof lucide !== 'undefined') {
                        lucide.createIcons();
                    } else if (typeof window.recreateLucide === 'function') {
                        window.recreateLucide();
                    }
                });
            </script>
        @endsection
