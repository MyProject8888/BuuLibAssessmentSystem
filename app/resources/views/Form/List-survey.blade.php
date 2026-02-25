{{--
/**
 * ===========================================================================================
 * ไฟล์: List-survey.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าแสดงรายการแบบสอบถามทั้งหมด (Survey List / Dashboard)
 * 
 * ทำไมต้องมี: ให้ผู้ดูแลระบบ/ผู้สร้างดูและจัดการแบบสอบถามได้
 *              - ค้นหา กรองตามสถานะ
 *              - สร้างแบบใหม่
 *              - เข้าไปดู/แก้ไขแบบเดิม
 * 
 * มาจากไหน: Menu หลัก หรือ Route: /Form/list
 * 
 * ส่วนประกอบ:
 *    1. Search bar - ค้นหาแบบสอบถาม
 *    2. Dropdown filters - กรองสถานะ (ใช้งาน/รอ/ปิด) และเรียงลำดับ
 *    3. Survey cards - การ์ดแสดงแบบสอบถามแต่ละรายการ
 *    4. Pagination - แบ่งหน้า
 * 
 * สถานะ (status):
 *    - active: ใช้งาน (สีเขียว)
 *    - pending: รอดำเนินการ (สีส้ม)
 *    - inactive: ปิดใช้งาน (สีแดง)
 */
--}}

@extends('Layouts.MainLayout')

@section('title', 'แบบสำรวจ')
@push('css')
<link rel="stylesheet" href="{{ asset('css/list-survey.css') }}?v={{ time() }}">
@endpush
<title>รายการ</title>

{{-- ===========================================================================================
     ส่วนที่ 1: Content หลัก
     =========================================================================================== --}}
@section('content')

{{-- ===========================================================================================
     ส่วนที่ 2: Filter Section - แถบค้นหาและกรอง
     =========================================================================================== --}}
<div class="fillter items-center gap-3 w-full md:w-auto inline-block">
    {{-- Search Box - ช่องค้นหา --}}
    <div class="relative ">
        <form method="GET" action="{{ route('Form.list') }}">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                {{-- ไอคอนแว่นขยาย --}}
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
                <span class="sr-only">Search icon</span>
            </div>
            <input type="text" name="q" id="search" value="{{ request()->get('q','') }}" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500  dark:border-gray-600 dark:placeholder-gray-400 dark:text-black dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search...">
            {{-- เก็บค่า filter/sort ปัจจุบันไว้เมื่อค้นหา --}}
            @foreach(request()->except(['q', 'page']) as $k => $v)
            @if(is_string($v) || is_numeric($v))
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
            @endforeach
        </form>
    </div>

    {{-- ===========================================================================================
         ส่วนที่ 3: คำนวณค่า label สำหรับปุ่ม dropdown
         =========================================================================================== --}}
    @php
    // คำนวณข้อความและสี dot ตาม query parameters ปัจจุบัน
    $statusParamTop = request()->get('status');
    if ($statusParamTop === 'active') { $statusLabel = 'ใช้งาน'; $statusDotClass = 'dot small green'; }
    elseif ($statusParamTop === 'pending') { $statusLabel = 'รอดำเนินการ'; $statusDotClass = 'dot small orange'; }
    elseif ($statusParamTop === 'inactive') { $statusLabel = 'ปิดใช้งาน'; $statusDotClass = 'dot small red'; }
    elseif ($statusParamTop === 'draft') { $statusLabel = 'แบบร่าง'; $statusDotClass = ''; }
    else { $statusLabel = 'สถานะ'; $statusDotClass = 'dot small'; }

    $filterParamTop = request()->get('filter');
    $sortParamTop = request()->get('sort');
    if ($filterParamTop === 'mine') $sortLabel = 'ของฉัน';
    elseif ($sortParamTop === 'participants') $sortLabel = 'จำนวนผู้มีส่วนร่วม';
    elseif ($sortParamTop === 'newest') $sortLabel = 'ล่าสุด';
    else $sortLabel = 'ลำดับ';

    $qsNoPage = request()->except(['page']);
    $qsNoStatus = request()->except(['status', 'page']);
    $qsNoSort = request()->except(['sort', 'page']);
    $qsNoFilter = request()->except(['filter', 'page']);
    $qsNoSortFilter = request()->except(['sort', 'filter', 'page']);
    @endphp

    {{-- ===========================================================================================
         ส่วนที่ 4: Filter Buttons - ปุ่มกรองและสร้างใหม่
         =========================================================================================== --}}
    <div class="yellobtn flex justify-end" id="filterSection">

        {{-- Dropdown สถานะ --}}
        <button id="dropdownStatusButton" data-dropdown-toggle="dropdownStatus" data-dropdown-delay="500" class="inline-flex items-center justify-center text-black bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
            @if($statusParamTop === 'draft')
            <i data-lucide="pencil" class="w-4 h-4 text-orange-500 me-2"></i>
            @elseif($statusParamTop)
            <span class="{{ $statusDotClass }} me-2"></span>
            @endif
            {{ $statusLabel }}
            <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
            </svg>
        </button>

        {{-- Dropdown menu สถานะ --}}
        <div id="dropdownStatus" class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
            <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownStatusButton">
                <li>
                    <a href="{{ request()->url() . (count($qsNoStatus) ? ('?' . http_build_query($qsNoStatus)) : '') }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">ทั้งหมด</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoStatus, ['status' => 'active'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter"><span class="dot small green"></span>ใช้งาน</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoStatus, ['status' => 'pending'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter"><span class="dot small orange"></span>รอดำเนินการ</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoStatus, ['status' => 'draft'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">
                        <i data-lucide="pencil" class="w-4 h-4 text-orange-500 me-2" style="margin-right: 0.5rem;"></i>แบบร่าง
                    </a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoStatus, ['status' => 'inactive'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter"><span class="dot small red"></span>ปิดใช้งาน</a>
                </li>

            </ul>
        </div>

        {{-- Dropdown เรียงลำดับ/กรอง --}}
        <button id="dropdownDelayButton" data-dropdown-toggle="dropdownDelay" data-dropdown-delay="500" class="inline-flex items-center justify-center text-black bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none" type="button">
            {{ $sortLabel }}
            <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
            </svg>
        </button>

        {{-- Dropdown menu เรียงลำดับ/กรอง --}}
        <div id="dropdownDelay" class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
            <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownDelayButton">
                <li>
                    <a href="{{ request()->url() . (count($qsNoSortFilter) ? ('?' . http_build_query($qsNoSortFilter)) : '') }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">ทั้งหมด</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoFilter, ['sort' => 'newest'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">ล่าสุด</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoSort, ['filter' => 'mine'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">ของฉัน</a>
                </li>
                <li>
                    <a href="{{ request()->url() . '?' . http_build_query(array_merge($qsNoFilter, ['sort' => 'participants'])) }}" class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded ajax-filter">จำนวนผู้มีส่วนร่วม</a>
                </li>
            </ul>
        </div>

        {{-- ปุ่มสร้างแบบประเมินใหม่ --}}
        <button type="button" id="createBtn" onclick="location.href='{{ route('Form.create') }}'" class="px-6 py-1.5   flex items-center gap-2 cursor-pointer">
            <i data-lucide="circle-plus" class="w-4 h-4"></i> <span class="btn-text">สร้างแบบประเมิน</span>
        </button>
    </div>
</div>

{{-- ===========================================================================================
     ส่วนที่ 5: Survey Cards Grid - ตารางการ์ดแบบสอบถาม
     =========================================================================================== --}}
<div id="surveysWrapper">
    {{-- สรุปจำนวนและสถานะ --}}
    <div class="total my-4 text-corlor-secondary flex justify-between items-center">
        @php
        // แปลง surveys เป็น collection ถ้ายังไม่ใช่
        $surveysCollection = $surveys instanceof \Illuminate\Pagination\LengthAwarePaginator ? $surveys : collect($surveys ?? []);

        // นับจำนวนตามสถานะ
        if (!isset($total)) {
        $total = $surveysCollection->count();
        $activeCount = $surveysCollection->where('status', 'active')->count();
        $pendingCount = $surveysCollection->where('status', 'pending')->count();
        $draftCount = $surveysCollection->where('status', 'draft')->count();
        $inactiveCount = $surveysCollection->where('status', 'inactive')->count();
        }
        if (!isset($draftCount)) {
            $draftCount = 0;
        }
        @endphp
        <div>ทั้งหมด : <span id="count-total">{{ $total }}</span> รายการ</div>

        {{-- แสดงจำนวนแต่ละสถานะ --}}
        <div class="status-grid inline-grid grid-cols-3 gap-4">
            <div><span class="dot small green"></span>ใช้งาน (<span id="count-active">{{ $activeCount }}</span>)</div>
            <div><span class="dot small orange"></span>รอดำเนินการ (<span id="count-pending">{{ $pendingCount + $draftCount }}</span>)</div>
            <div><span class="dot small red"></span>ไม่ใช้งาน (<span id="count-inactive">{{ $inactiveCount }}</span>)</div>
            <!-- <div><i data-lucide="pencil" class="w-3 h-3 text-orange-500 inline"></i> แบบร่าง ({{ $draftCount }})</div> -->
        </div>

        {{-- ===========================================================================================
             ส่วนที่ 6: Pagination - แบ่งหน้าและเลือกจำนวนต่อหน้า
             =========================================================================================== --}}
        <nav aria-label="Page navigation example" class="flex items-center space-x-4">
            @if($surveys instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $surveys->appends(request()->query())->onEachSide(1)->links('pagination.custom') }}
            @endif

            {{-- Dropdown เลือกจำนวนต่อหน้า --}}
            <form class="w-32 mx-auto" method="GET" action="{{ url()->current() }}">
                @foreach(request()->except(['per_page', 'page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <label for="per_page" class="sr-only">Select an option</label>
                <select id="per_page" name="per_page" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm leading-4 rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="12" {{ request('per_page', 12) == 12 ? 'selected' : '' }}>12 per page</option>
                    <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24 per page</option>
                    <option value="48" {{ request('per_page') == 48 ? 'selected' : '' }}>48 per page</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                </select>
            </form>
        </nav>
    </div>

    {{-- ===========================================================================================
         ส่วนที่ 7: Survey Cards - การ์ดแบบสอบถามแต่ละรายการ
         =========================================================================================== --}}
    <div class="survey-grid ">
        @if($surveysCollection->isEmpty())
        {{-- แสดงเมื่อไม่มีแบบสอบถาม --}}
        <div class="empty-state p-6 bg-white rounded-base border border-default">ยังไม่มีแบบสำรวจ</div>
        @else
        {{-- วนลูปแสดงการ์ดแต่ละรายการ --}}
        @foreach($surveysCollection as $survey)
        @php
        // กำหนดสีตามสถานะ
        $status = $survey->status ?? ($survey['status'] ?? 'pending');
        $class = 'status-orange';
        if ($status === 'active') {
            $class = 'status-green';
        } elseif ($status === 'inactive') {
            $class = 'status-red';
        } elseif ($status === 'draft') {
            $class = 'status-orange';
        }
        
        // ดึงข้อมูลแบบสอบถาม
        $name = $survey->title ?? $survey->name ?? 'ไม่ระบุชื่อ';
        $start = $survey->start_date ?? $survey->startDate ?? $survey->created_at ?? $survey->createdAt ?? '-';
        $end = $survey->end_date ?? $survey->endDate ?? '-';
        $participants = $survey->participants_count ?? $survey->participants ?? $survey->participantsCount ?? '-';
        $limit = $survey->limit ?? $survey->Form_limit ?? '-';
        $owner = optional($survey->owner)->name ?? $survey->owner_name ?? $survey->created_by ?? '-';
        @endphp
        <div class="survey-card {{ $class }}" data-form-id="{{ $survey->id }}" data-form-uuid="{{ $survey->Form_uuid }}" data-limit="{{ $limit }}" data-status="{{ $status }}">
            {{-- ลิงก์ไปหน้า dashboard ของแบบสอบถามนั้น --}}
            <a href="{{ route('Form.subdashboard', $survey->id) }}" class="card-link block text-inherit no-underline">
                @if($status === 'draft')
                    <i data-lucide="pencil" class="absolute top-4 right-4 w-4 h-4 text-orange-500" title="{{ $status }}"></i>
                @else
                    <div class="status-dot" title="{{ $status }}"></div>
                @endif
                <h4 class="card-title">{{ $name }}</h4>
                <div class="card-content">
                    <div class="card-row">
                        <div class="label">เปิดเมื่อ</div>
                        <div class="value">{{ $start }}</div>
                    </div>
                    <div class="card-row">
                        <div class="label">หมดเวลา</div>
                        <div class="value">{{ $end }}</div>
                    </div>
                    <div class="card-row">
                        <div class="label">จำนวนผู้ร่วม / จำกัด</div>
                        <div class="value participants-value">{{ $participants }} / {{ $limit }}</div>
                    </div>
                    @php $isAdminRole = optional(Auth::user()->role)->Role_name === 'Admin'; @endphp
                    @if(!$isAdminRole)
                    <div class="card-row">
                        <div class="label">สร้างโดย</div>
                        <div class="value">{{ $owner }}</div>
                    </div>
                    @endif
                </div>
            </a>
            {{-- ปุ่มแชร์ลิงก์ --}}
            <button class="share-btn" data-url="{{ url('/Form/' . $survey->Form_uuid) }}" aria-label="share"><i data-lucide="share-2"></i></button>
            {{-- ปุ่มดู --}}
            <a href="{{ url('/Form/' . $survey->Form_uuid) }}" class="view-btn"><i data-lucide="eye" class="w-4 h-4"></i> ดู</a>
        </div>
        @endforeach
        @endif
    </div>

</div>

{{-- ===========================================================================================
     ส่วนที่ 8: JavaScript - AJAX Search และ Filter
     ===========================================================================================
     ทำไมต้องมี: ให้ค้นหาและกรองโดยไม่ต้อง reload หน้าทั้งหมด (ลื่นไหลกว่า)
     ทำงานอย่างไร:
        1. debounce - ชะลอการค้นหา ไม่ให้ยิง request ทุกตัวอักษร
        2. fetchAndReplace - ดึง HTML ใหม่มาแทนที่ส่วนที่ต้องการ
        3. AJAX filter - กดเลือก dropdown แล้วอัพเดตทันที
--}}
<script>
    // สร้างไอคอน Lucide
    if (typeof window.recreateLucide === 'function') window.recreateLucide();

    (function() {
        const input = document.getElementById('search');
        const wrapperId = 'surveysWrapper';
        
        // debounce: รอให้หยุดพิมพ์ก่อนค่อยค้นหา (ป้องกันยิง request ถี่เกินไป)
        const debounce = (fn, wait) => {
            let t;
            return (...a) => {
                clearTimeout(t);
                t = setTimeout(() => fn(...a), wait);
            }
        };

        // ดึง HTML ใหม่มาแทนที่ (AJAX)
        async function fetchAndReplace(url, replaceUrl = true) {
            try {
                const toRelative = function(u) {
                    try {
                        const parsed = new URL(u, window.location.origin);
                        return parsed.pathname + (parsed.search || '') + (parsed.hash || '');
                    } catch (err) { return u; }
                };
                const safeUrl = toRelative(url);
                const res = await fetch(safeUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) return;
                const txt = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(txt, 'text/html');
                
                // แทนที่ส่วน surveys wrapper
                const newWrap = doc.getElementById(wrapperId);
                const oldWrap = document.getElementById(wrapperId);
                if (newWrap && oldWrap) {
                    oldWrap.innerHTML = newWrap.innerHTML;
                }

                // แทนที่ส่วน filter buttons
                const newFilters = doc.getElementById('filterSection');
                const oldFilters = document.getElementById('filterSection');
                if (newFilters && oldFilters) {
                    oldFilters.innerHTML = newFilters.innerHTML;
                    if (typeof initFlowbite === 'function') initFlowbite();
                }

                // สร้างไอคอนใหม่
                if (typeof window.recreateLucide === 'function') window.recreateLucide();

                // อัพเดต URL ใน address bar (ไม่ reload หน้า)
                if (replaceUrl) history.replaceState(null, '', safeUrl);
            } catch (e) {
                console.error('AJAX fetch failed', e);
            }
        }

        // ค้นหาแบบ debounce (รอ 200ms หลังหยุดพิมพ์)
        const doSearch = debounce(function() {
            const params = new URLSearchParams(window.location.search);
            params.set('q', input.value || '');
            params.delete('page'); // กลับไปหน้า 1 เมื่อค้นหาใหม่
            const url = window.location.pathname + (params.toString() ? ('?' + params.toString()) : '');
            fetchAndReplace(url, true);
        }, 200);

        // Event listener สำหรับช่องค้นหา
        if (input) {
            input.addEventListener('input', doSearch);
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const params = new URLSearchParams(window.location.search);
                    params.set('q', input.value || '');
                    params.delete('page');
                    fetchAndReplace(window.location.pathname + (params.toString() ? ('?' + params.toString()) : ''), true);
                }
            });
        }

        // จับคลิกลิงก์ dropdown filter (ajax-filter class)
        document.addEventListener('click', function(e) {
            const a = e.target.closest && e.target.closest('a.ajax-filter');
            if (!a) return;
            e.preventDefault();
            const href = a.getAttribute('href');
            if (href) fetchAndReplace((function(u){ try { const p=new URL(u, window.location.origin); return p.pathname + (p.search || '') + (p.hash || ''); } catch(e){ return u; } })(href), true);
            // อัพเดตค่าในช่องค้นหาจาก URL ใหม่
            try {
                const u = new URL((function(u){ try { const p=new URL(u, window.location.origin); return p.pathname + (p.search || '') + (p.hash || ''); } catch(e){ return u; } })(href), window.location.origin);
                const q = u.searchParams.get('q') || '';
                if (input) input.value = q;
            } catch (err) {}
        });

        // เปลี่ยนจำนวนต่อหน้า (per_page dropdown)
        document.addEventListener('change', function(e) {
            if (e.target && e.target.id === 'per_page') {
                const form = e.target.form;
                if (!form) return;

                const formData = new FormData(form);
                const params = new URLSearchParams();
                for (const [key, value] of formData.entries()) {
                    params.set(key, value);
                }

                const url = window.location.pathname + '?' + params.toString();
                fetchAndReplace(url, true);
            }
        });

        // ปุ่มแชร์ - เปิด ShareDialog
        document.addEventListener('click', function(e) {
            const btn = e.target.closest && e.target.closest('button.share-btn');
            if (!btn) return;
            const url = btn.getAttribute('data-url');
            if (url && window.showShareDialog) {
                window.showShareDialog(url);
            }
        });
    })();

</script>

<script>
    (function(){
        if (window.__surveyListPolling) return;
        window.__surveyListPolling = true;
        function setTextIfChanged(el, val) {
            if (!el) return;
            const s = String(val);
            if (el.textContent !== s) el.textContent = s;
        }
        function updateCounts() {
            const cards = Array.from(document.querySelectorAll('.survey-card'));
            let active = 0, pending = 0, inactive = 0;
            cards.forEach(c => {
                const st = c.getAttribute('data-status');
                if (st === 'active') active++;
                else if (st === 'inactive') inactive++;
                else pending++;
            });
            const ca = document.getElementById('count-active');
            const cp = document.getElementById('count-pending');
            const ci = document.getElementById('count-inactive');
            setTextIfChanged(ca, active);
            setTextIfChanged(cp, pending);
            setTextIfChanged(ci, inactive);
        }
        async function fetchResponses() {
            try {
                const res = await fetch('/dashboard/form-responses', { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                document.querySelectorAll('.survey-card').forEach(card => {
                    const id = card.getAttribute('data-form-id');
                    if (!id) return;
                    const count = data[id] ?? null;
                    if (count !== null) {
                        const limit = card.getAttribute('data-limit') ?? '';
                        const v = card.querySelector('.participants-value');
                        const newText = String(count) + ' / ' + String(limit);
                        if (v && v.textContent !== newText) v.textContent = newText;
                    }
                });
            } catch (e) {}
        }
        async function fetchStatuses() {
            const cards = Array.from(document.querySelectorAll('.survey-card'));
            const tasks = cards.map(async card => {
                const uuid = card.getAttribute('data-form-uuid');
                if (!uuid) return;
                try {
                    const res = await fetch(`/Form/${uuid}/status`, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                    if (!res.ok) return;
                    const d = await res.json();
                    const status = String(d.status || 'inactive');
                    const cls = ['status-green','status-orange','status-red'];
                    cls.forEach(k => card.classList.remove(k));
                    if (status === 'active') card.classList.add('status-green');
                    else if (status === 'inactive') card.classList.add('status-red');
                    else card.classList.add('status-orange');
                    card.setAttribute('data-status', status);
                    const dot = card.querySelector('.status-dot');
                    if (dot) dot.setAttribute('title', status);
                } catch (e) {}
            });
            await Promise.all(tasks);
        }
        async function fetchSummary() {
            try {
                const toRelative = function(u) {
                    try {
                        const parsed = new URL(u, window.location.origin);
                        return parsed.pathname + (parsed.search || '') + (parsed.hash || '');
                    } catch (err) { return u; }
                };
                const current = new URL(window.location.href);
                const params = new URLSearchParams(current.search);
                params.delete('page'); // ไม่ต้องใช้ page ตอนสรุป
                const url = toRelative('/Form/status-counts' + (params.toString() ? ('?' + params.toString()) : ''));
                const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const j = await res.json();
                const ca = document.getElementById('count-active');
                const cp = document.getElementById('count-pending');
                const ci = document.getElementById('count-inactive');
                const ct = document.getElementById('count-total');
                if (typeof j.total !== 'undefined') setTextIfChanged(ct, j.total);
                if (typeof j.active !== 'undefined') setTextIfChanged(ca, j.active);
                if (typeof j.pending !== 'undefined') setTextIfChanged(cp, (j.pending || 0) + (j.draft || 0));
                if (typeof j.inactive !== 'undefined') setTextIfChanged(ci, j.inactive);
            } catch (e) {}
        }
        async function tick() {
            await Promise.all([fetchStatuses(), fetchResponses(), fetchSummary()]);
        }
        document.addEventListener('visibilitychange', function(){
            if (!document.hidden) tick();
        });
        tick();
        setInterval(tick, 7000);
    })();
</script>

{{-- Share Dialog Component --}}
@include('Form.share.ShareDialog')

{{-- Loading Overlay --}}
@include('Loading')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof window.showLoading === 'function') {
            window.showLoading();
        }
    });
    
    window.addEventListener('load', function() {
        if (typeof window.hideLoading === 'function') {
           // Hide after a short delay
           setTimeout(window.hideLoading, 500); 
        }
    });
</script>

@endsection
