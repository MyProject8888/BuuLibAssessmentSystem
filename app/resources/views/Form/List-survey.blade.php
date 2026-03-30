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
            <div class="search-icon">
                {{-- ไอคอนแว่นขยาย --}}
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
                <span class="sr-only">Search icon</span>
            </div>
            <input type="text" name="q" id="search" value="{{ request()->get('q','') }}" class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500  dark:border-gray-600 dark:placeholder-gray-400 dark:text-black dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search...">
            <div class="date-range mt-2 flex items-center gap-2">
                <input type="date" name="created_from" id="created_from" value="{{ request()->get('created_from','') }}" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:text-black">
                <span class="text-sm text-gray-600">ถึง</span>
                <input type="date" name="created_to" id="created_to" value="{{ request()->get('created_to','') }}" class="block p-2 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:border-gray-600 dark:text-black">
            </div>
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
        $image = $survey->image_url ?? null;
        @endphp
        <div class="survey-card {{ $class }}" data-form-id="{{ $survey->id }}" data-form-uuid="{{ $survey->Form_uuid }}" data-limit="{{ $limit }}" data-status="{{ $status }}">
            {{-- ลิงก์ไปหน้า dashboard ของแบบสอบถามนั้น --}}
            <a href="{{ route('Form.subdashboard', $survey->id) }}" class="card-link block text-inherit no-underline">
                @if($status === 'draft')
                    <i data-lucide="pencil" class="absolute top-4 right-4 w-4 h-4 text-orange-500" title="{{ $status }}"></i>
                @else
                    <div class="status-dot" title="{{ $status }}"></div>
                @endif
                <div class="card-image mb-3">
                    @if(!empty($image))
                        <img src="{{ $image }}" alt="{{ $name }}">
                    @else
                        <img src="{{ asset('asset/images/no-image.svg') }}" alt="No image">
                    @endif
                </div>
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
                    <!-- @php $isAdminRole = optional(Auth::user())->Role_id === 2; @endphp
                    @if(!$isAdminRole)
                    <div class="card-row">
                        <div class="label">สร้างโดย</div>
                        <div class="value">{{ $owner }}</div>
                    </div>
                    @endif -->
                </div>
            </a>
            {{-- ปุ่มแชร์ลิงก์ --}}
            <button class="share-btn" data-url="{{ url('/Form/' . $survey->Form_uuid) }}" aria-label="share"><i data-lucide="share-2"></i></button>
            <!-- random -->
             <button class="random-btn" id="openRandomPicker" data-url="{{ url('/Form/' . $survey->Form_uuid) }}" aria-label="random"><i data-lucide="dices"></i></button>
            {{-- ปุ่มดู --}}
            <a href="{{ url('/Form/' . $survey->Form_uuid) }}" class="view-btn"><i data-lucide="eye" class="w-4 h-4"></i> ดู</a>
        </div>
        @endforeach
        @endif

        {{-- ==================== RANDOM PICKER MODAL ==================== --}}
        <div id="randomPickerModal" class="hidden fixed inset-0 flex items-center justify-center p-4" style="z-index: 99999;">
            <div class="absolute inset-0 random-picker-backdrop" id="randomPickerOverlay"></div>
            <div class="relative w-full mx-4 overflow-hidden animate-modal-in" style="background: #ffffff; z-index: 1; border-radius: 28px; max-width: 440px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 25px 60px rgba(0,0,0,0.3), 0 0 0 1px rgba(0,0,0,0.05);">

                {{-- Modal Header with system blue --}}
                <div class="px-8 py-5" style="background: linear-gradient(135deg, var(--color-third) 0%, #3575ed 100%);">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl">&#127942;</span>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-xl font-bold text-white">สุ่มรายชื่อรับรางวัล</h3>
                            <p class="text-sm" style="color: rgba(255,255,255,0.7);" id="randomPickerSubtitle">เลือกจำนวนและกดสุ่ม!</p>
                        </div>
                        {{-- Close button (inline with header) --}}
                        <button type="button" id="closeRandomPicker" class="flex-shrink-0 p-2.5 rounded-full transition-all duration-200 hover:rotate-90" style="background: rgba(255,255,255,0.25); border: 2px solid rgba(255,255,255,0.4);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Modal Body (scrollable) --}}
                <div class="px-8 py-6 overflow-y-auto modal-scroll" style="flex: 1; min-height: 0;">
                    {{-- Winner count selector --}}
                    <div class="mb-6">
                        <label class="block text-xs font-semibold mb-3 tracking-wide" style="color: var(--color-gray-dark); text-transform: uppercase; letter-spacing: 0.08em;">จำนวนผู้โชคดี</label>
                        <div class="flex gap-2.5 flex-wrap">
                            <button type="button" class="winner-count-btn active" data-count="1">1 คน</button>
                            <button type="button" class="winner-count-btn" data-count="3">3 คน</button>
                            <button type="button" class="winner-count-btn" data-count="5">5 คน</button>
                            <div class="flex items-center gap-1.5">
                                <input type="number" id="customWinnerCount" min="1" max="100" placeholder="อื่นๆ"
                                    class="custom-winner-input" />
                                <span class="text-xs" style="color: var(--color-gray-dark);">คน</span>
                            </div>
                        </div>
                    </div>

                    {{-- Exclude previous winners checkbox --}}
                    <div class="mb-6 flex items-center gap-2.5 px-4 py-3 rounded-xl" style="background: var(--color-gray-light); border: 1px solid #e5e7eb;">
                        <input type="checkbox" id="excludePrevWinners" checked class="w-4 h-4 rounded" style="accent-color: var(--color-third);">
                        <label for="excludePrevWinners" class="text-sm" style="color: var(--color-gray-dark);">ไม่ซ้ำกับผู้ที่ถูกสุ่มไปแล้ว</label>
                    </div>

                    {{-- Shuffle display area --}}
                    <div id="shuffleDisplay" class="relative mb-6 rounded-2xl" style="background: linear-gradient(135deg, #FFF8DC 0%, #fff5c3 100%); border: 2px dashed var(--color-primary); min-height: 150px;">
                        <div id="shuffleIdle" class="flex items-center justify-center text-center py-8" style="min-height: 150px;">
                            <div>
                                <div class="text-5xl mb-3" style="filter: drop-shadow(0 4px 12px rgba(255,187,0,0.3));">&#127922;</div>
                                <p class="text-sm" style="color: var(--color-gray-dark);">กดปุ่มด้านล่างเพื่อเริ่มสุ่ม</p>
                            </div>
                        </div>
                        <div id="shuffleRunning" class="hidden flex items-center justify-center text-center py-4 w-full" style="min-height: 150px;">
                            <div id="shuffleNameDisplay" class="text-3xl font-black truncate px-6 transition-all" style="color: var(--color-third); text-shadow: 0 0 20px rgba(31,96,227,0.3);"></div>
                        </div>
                        <div id="shuffleResult" class="hidden w-full py-3 px-3 overflow-y-auto modal-scroll" style="max-height: 300px;">
                            {{-- Winners will be injected here --}}
                        </div>
                    </div>

                    {{-- Action buttons --}}
                    <div class="flex gap-3 mt-2">
                        <button type="button" id="startRandomBtn"
                            class="flex-1 py-4 font-bold shadow-lg transition-all duration-300 transform hover:scale-[1.02] text-lg text-white"
                            style="background: linear-gradient(135deg, var(--color-primary), #e5a800); box-shadow: 0 8px 25px rgba(255,187,0,0.35); border-radius: 16px;">
                            &#127922; เริ่มสุ่ม!
                        </button>
                        <button type="button" id="resetRandomBtn"
                            class="hidden px-5 py-4 font-semibold transition-all duration-200"
                            style="background: var(--color-gray-light); color: var(--color-gray-dark); border: 1px solid #e5e7eb; border-radius: 16px;">
                            สุ่มใหม่
                        </button>
                    </div>

                    {{-- Previous winners section --}}
                    <div id="prevWinnersSection" class="hidden mt-6 pt-5" style="border-top: 1px solid #e5e7eb;">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-semibold flex items-center gap-2 tracking-wide" style="color: var(--color-gray-dark); text-transform: uppercase; letter-spacing: 0.08em;">
                                &#11088; ผู้โชคดีทั้งหมด <span id="prevWinnersCount" class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold rounded-full" style="background: var(--color-primary); color: #fff; min-width: 22px;">0</span>
                            </h4>
                            <button type="button" id="clearWinnersBtn" class="text-xs transition-colors px-2 py-1 rounded-md" style="color: var(--color-danger); background: rgba(239,68,68,0.08);">ล้างทั้งหมด</button>
                        </div>
                        <div id="prevWinnersList" class="max-h-[200px] overflow-y-auto modal-scroll"></div>
                    </div>
                </div>
            </div>

            {{-- Confetti canvas --}}
            <canvas id="confettiCanvas" class="pointer-events-none absolute inset-0 w-full h-full" style="z-index:9999;"></canvas>
        </div>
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
                        return parsed.pathname + (parsed.search || '') + (parsed.hash || ''); // แปลงเป็นเส้นทางสัมพัทธ์เพื่อหลีกเลี่ยง CORS/โดเมนต่างกัน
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
            try {
                const fromEl = document.getElementById('created_from');
                const toEl = document.getElementById('created_to');
                const fv = fromEl ? (fromEl.value || '') : '';
                const tv = toEl ? (toEl.value || '') : '';
                if (fv) params.set('created_from', fv); else params.delete('created_from');
                if (tv) params.set('created_to', tv); else params.delete('created_to');
            } catch (e) {}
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
                    try {
                        const fromEl = document.getElementById('created_from');
                        const toEl = document.getElementById('created_to');
                        const fv = fromEl ? (fromEl.value || '') : '';
                        const tv = toEl ? (toEl.value || '') : '';
                        if (fv) params.set('created_from', fv); else params.delete('created_from');
                        if (tv) params.set('created_to', tv); else params.delete('created_to');
                    } catch (e) {}
                    params.delete('page');
                    fetchAndReplace(window.location.pathname + (params.toString() ? ('?' + params.toString()) : ''), true);
                }
            });
        }
        // อัปเดตเมื่อเลือกวันที่
        ['created_from','created_to'].forEach(function(id){
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('change', function(){
                const params = new URLSearchParams(window.location.search);
                const v = el.value || '';
                if (id === 'created_from') { if (v) params.set('created_from', v); else params.delete('created_from'); }
                if (id === 'created_to') { if (v) params.set('created_to', v); else params.delete('created_to'); }
                params.delete('page');
                const url = window.location.pathname + (params.toString() ? ('?' + params.toString()) : '');
                fetchAndReplace(url, true);
            });
        });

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

     // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="folder-modal-"]:not(.hidden)').forEach(function(modal) {
                    modal.classList.add('hidden');
                });
                var rpm = document.getElementById('randomPickerModal');
                if (rpm) rpm.classList.add('hidden');
                // notify picker to reset its internal state
                try { document.dispatchEvent(new CustomEvent('randomPickerClosed')); } catch (e) {}
            }
        });

        // ==================== RANDOM NAME PICKER ====================
        (function() {
            const modal        = document.getElementById('randomPickerModal');
            const overlay      = document.getElementById('randomPickerOverlay');
            const openBtn      = document.getElementById('openRandomPicker');
            const closeBtn     = document.getElementById('closeRandomPicker');
            const startBtn     = document.getElementById('startRandomBtn');
            const resetBtn     = document.getElementById('resetRandomBtn');
            const shuffleDisp  = document.getElementById('shuffleDisplay');
            const idleView     = document.getElementById('shuffleIdle');
            const runningView  = document.getElementById('shuffleRunning');
            const resultView   = document.getElementById('shuffleResult');
            const nameDisp     = document.getElementById('shuffleNameDisplay');
            const subtitle     = document.getElementById('randomPickerSubtitle');
            const prevSection  = document.getElementById('prevWinnersSection');
            const prevList     = document.getElementById('prevWinnersList');
            const clearBtn     = document.getElementById('clearWinnersBtn');
            const excludeCheck = document.getElementById('excludePrevWinners');
            const customInput  = document.getElementById('customWinnerCount');
            const countBtns    = document.querySelectorAll('.winner-count-btn');
            const canvas       = document.getElementById('confettiCanvas');

            // Names pool (filled when opening the picker for a specific form)
            let allNames = [];

            // Fetch respondent names for a given form uuid (fallbacks handled by caller)
            async function fetchRespondentNames(uuid) {
                try {
                    const res = await fetch('/Form/' + encodeURIComponent(uuid) + '/respondents', { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                    if (!res.ok) return [];
                    const j = await res.json();
                    if (Array.isArray(j)) return j.map(s => (s || '').toString().trim()).filter(s => s && s !== '-');
                } catch (e) {}
                return [];
            }

            let winnerCount = 1;
            // store prev winners per-form (keyed by form uuid)
            const prevByForm = {}; // { [uuid]: { allPrevWinners: [], prevRounds: [] } }
            let currentFormUuid = null;
            let allPrevWinners = [];  // flat list of previous winners for current form
            let prevRounds = [];      // array of arrays, each is a round's winners for current form
            let isRunning = false;

            // Count selector
            countBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    countBtns.forEach(function(b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    winnerCount = parseInt(btn.dataset.count);
                    customInput.value = '';
                });
            });
            customInput.addEventListener('input', function() {
                const v = parseInt(customInput.value);
                if (v > 0) {
                    countBtns.forEach(function(b) { b.classList.remove('active'); });
                    winnerCount = v;
                }
            });

            // Open / close modal: wire each .random-btn to load names for that form
            const openBtns = document.querySelectorAll('.random-btn');
            openBtns.forEach(function(btn) {
                btn.addEventListener('click', async function(e) {
                    const card = btn.closest && btn.closest('.survey-card');
                    const uuid = card ? (card.dataset.formUuid || card.getAttribute('data-form-uuid')) : null;
                    let names = [];
                    if (uuid) names = await fetchRespondentNames(uuid);
                    // fallback: parse DOM table if available
                    if ((!names || names.length === 0) && document.querySelectorAll('#tableBody tr[data-name]').length) {
                        document.querySelectorAll('#tableBody tr[data-name]').forEach(function(row) {
                            const n = row.dataset.name;
                            if (n && n.trim() !== '' && n !== '-') names.push(n.trim());
                        });
                    }
                    if (!names || names.length === 0) {
                        alert('ยังไม่มีรายชื่อผู้ทำแบบประเมิน');
                        return;
                    }
                    allNames = names.slice();
                    // switch current form context and load any saved prev winners
                    currentFormUuid = uuid || null;
                    if (currentFormUuid && prevByForm[currentFormUuid]) {
                        allPrevWinners = prevByForm[currentFormUuid].allPrevWinners.slice();
                        prevRounds = prevByForm[currentFormUuid].prevRounds.slice();
                    } else {
                        allPrevWinners = [];
                        prevRounds = [];
                    }
                    renderPrevWinners();
                    modal.classList.remove('hidden');
                    subtitle.textContent = 'ผู้ทำแบบประเมินทั้งหมด ' + allNames.length + ' คน';
                    resizeCanvas();
                });
            });
            function closeAndReset() {
                modal.classList.add('hidden');
                // clear current context and pools
                currentFormUuid = null;
                allNames = [];
                allPrevWinners = [];
                prevRounds = [];
                nameDisp.textContent = '';
                renderPrevWinners();
                resetView();
            }

            closeBtn.addEventListener('click', function() { closeAndReset(); });
            overlay.addEventListener('click', function() { closeAndReset(); });
            // also listen for global close event (Escape handler dispatches this)
            document.addEventListener('randomPickerClosed', function() { closeAndReset(); });

            // Reset view
            function resetView() {
                idleView.classList.remove('hidden');
                runningView.classList.add('hidden');
                resultView.classList.add('hidden');
                resetBtn.classList.add('hidden');
                startBtn.classList.remove('hidden');
                shuffleDisp.classList.remove('shuffle-animating');
                startBtn.disabled = false;
                startBtn.textContent = '\u{1F3B2} เริ่มสุ่ม!';
            }
            resetBtn.addEventListener('click', resetView);

            // Confetti
            function resizeCanvas() {
                canvas.width = modal.offsetWidth;
                canvas.height = modal.offsetHeight;
            }
            window.addEventListener('resize', function() {
                if (!modal.classList.contains('hidden')) resizeCanvas();
            });

            function launchConfetti() {
                const ctx = canvas.getContext('2d');
                resizeCanvas();
                const W = canvas.width, H = canvas.height;
                const pieces = [];
                const colors = ['#f59e0b','#ef4444','#3b82f6','#10b981','#8b5cf6','#ec4899','#f97316','#14b8a6'];
                for (let i = 0; i < 120; i++) {
                    pieces.push({
                        x: W / 2 + (Math.random() - 0.5) * 60,
                        y: H * 0.4,
                        vx: (Math.random() - 0.5) * 12,
                        vy: -Math.random() * 14 - 4,
                        w: Math.random() * 10 + 4,
                        h: Math.random() * 6 + 3,
                        color: colors[Math.floor(Math.random() * colors.length)],
                        rotation: Math.random() * 360,
                        rotSpeed: (Math.random() - 0.5) * 15,
                        gravity: 0.25 + Math.random() * 0.15,
                        opacity: 1
                    });
                }
                let frame = 0;
                function draw() {
                    ctx.clearRect(0, 0, W, H);
                    let alive = false;
                    pieces.forEach(function(p) {
                        p.vy += p.gravity;
                        p.x += p.vx;
                        p.y += p.vy;
                        p.rotation += p.rotSpeed;
                        p.vx *= 0.99;
                        if (frame > 40) p.opacity -= 0.015;
                        if (p.opacity <= 0) return;
                        alive = true;
                        ctx.save();
                        ctx.globalAlpha = Math.max(0, p.opacity);
                        ctx.translate(p.x, p.y);
                        ctx.rotate(p.rotation * Math.PI / 180);
                        ctx.fillStyle = p.color;
                        ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h);
                        ctx.restore();
                    });
                    frame++;
                    if (alive && frame < 200) requestAnimationFrame(draw);
                    else ctx.clearRect(0, 0, W, H);
                }
                requestAnimationFrame(draw);
            }

            // Main random logic - refresh latest respondent names right before each draw
            startBtn.addEventListener('click', async function() {
                if (isRunning) return;

                // Refresh the names list from server if we have a form uuid
                if (currentFormUuid) {
                    try {
                        const fresh = await fetchRespondentNames(currentFormUuid);
                        if (Array.isArray(fresh) && fresh.length) {
                            allNames = fresh.slice();
                            subtitle.textContent = 'ผู้ทำแบบประเมินทั้งหมด ' + allNames.length + ' คน';
                        }
                    } catch (e) {
                        // ignore fetch errors and proceed with existing list
                    }
                }

                let pool = allNames.slice();
                if (excludeCheck.checked && allPrevWinners.length > 0) {
                    pool = pool.filter(function(n) { return allPrevWinners.indexOf(n) === -1; });
                }

                const pickCount = Math.min(winnerCount, pool.length);
                if (pickCount === 0) {
                    alert('ไม่มีรายชื่อที่สามารถสุ่มได้ (อาจถูกสุ่มไปหมดแล้ว)');
                    return;
                }

                isRunning = true;
                startBtn.disabled = true;

                // Show running state
                idleView.classList.add('hidden');
                resultView.classList.add('hidden');
                runningView.classList.remove('hidden');
                shuffleDisp.classList.add('shuffle-animating');

                // Pick winners using Fisher-Yates partial shuffle
                const shuffled = pool.slice();
                for (let i = shuffled.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    var tmp = shuffled[i]; shuffled[i] = shuffled[j]; shuffled[j] = tmp;
                }
                const winners = shuffled.slice(0, pickCount);

                // Animate: cycle through names quickly then slow down
                const totalDuration = 2500; // ms
                const startTime = performance.now();
                let lastSwap = 0;

                function animateNames(now) {
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / totalDuration, 1);
                    // Interval gets longer as we approach the end
                    const interval = 40 + Math.pow(progress, 3) * 300;

                    if (now - lastSwap > interval) {
                        const randomIdx = Math.floor(Math.random() * pool.length);
                        nameDisp.textContent = pool[randomIdx];
                        lastSwap = now;
                    }

                    if (progress < 1) {
                        requestAnimationFrame(animateNames);
                    } else {
                        // Show final result
                        showWinners(winners);
                    }
                }
                requestAnimationFrame(animateNames);
            });

            function showWinners(winners) {
                isRunning = false;
                shuffleDisp.classList.remove('shuffle-animating');
                runningView.classList.add('hidden');
                resultView.classList.remove('hidden');
                resultView.innerHTML = '';
                startBtn.classList.add('hidden');
                resetBtn.classList.remove('hidden');

                // Decide layout: cards for <=5, compact grid for 6+
                const isMany = winners.length >= 6;

                if (isMany) {
                    // Grid layout: top 3 as highlight cards, rest as badges
                    var topWinners = winners.slice(0, 3);
                    var restWinners = winners.slice(3);

                    // Top 3 section
                    var topSection = document.createElement('div');
                    topSection.className = 'space-y-2 mb-3';
                    topWinners.forEach(function(name, idx) {
                        var card = document.createElement('div');
                        card.className = 'winner-card compact winner-card-enter';
                        card.style.animationDelay = (idx * 0.1) + 's';
                        card.style.opacity = '0';

                        var rank = document.createElement('div');
                        rank.className = 'winner-rank';
                        rank.textContent = (idx + 1);

                        var nameEl = document.createElement('div');
                        nameEl.className = 'winner-name';
                        nameEl.textContent = name;
                        nameEl.title = name;

                        var trophy = document.createElement('div');
                        trophy.className = 'ml-auto text-lg flex-shrink-0';
                        trophy.textContent = idx === 0 ? '\u{1F3C6}' : '\u{2B50}';

                        card.appendChild(rank);
                        card.appendChild(nameEl);
                        card.appendChild(trophy);
                        topSection.appendChild(card);
                    });
                    resultView.appendChild(topSection);

                    // Separator
                    var sep = document.createElement('div');
                    sep.className = 'flex items-center gap-2 my-2';
                    sep.innerHTML = '<div style="height:1px;flex:1;background:rgba(0,0,0,0.1);"></div>' +
                        '<span class="text-xs font-semibold" style="color:var(--color-gray-dark);">\u0e25\u0e33\u0e14\u0e31\u0e1a\u0e17\u0e35\u0e48 4-' + winners.length + '</span>' +
                        '<div style="height:1px;flex:1;background:rgba(0,0,0,0.1);"></div>';
                    resultView.appendChild(sep);

                    // Rest as numbered badges in a wrap grid
                    var badgeGrid = document.createElement('div');
                    badgeGrid.className = 'flex flex-wrap gap-1.5';
                    restWinners.forEach(function(name, idx) {
                        var badge = document.createElement('div');
                        badge.className = 'winner-badge winner-card-enter';
                        badge.style.animationDelay = Math.min((idx + 3) * 0.06, 1.2) + 's';
                        badge.style.opacity = '0';
                        badge.title = name;

                        var num = document.createElement('span');
                        num.className = 'winner-badge-num';
                        num.textContent = (idx + 4);

                        var nameSpan = document.createElement('span');
                        nameSpan.className = 'winner-badge-name';
                        nameSpan.textContent = name;

                        badge.appendChild(num);
                        badge.appendChild(nameSpan);
                        badgeGrid.appendChild(badge);
                    });
                    resultView.appendChild(badgeGrid);

                } else {
                    // Standard card layout for <=5
                    var container = document.createElement('div');
                    container.className = 'space-y-2';

                    var isCompact = winners.length > 3;

                    winners.forEach(function(name, idx) {
                        var card = document.createElement('div');
                        card.className = 'winner-card winner-card-enter' + (isCompact ? ' compact' : '');
                        card.style.animationDelay = (idx * 0.12) + 's';
                        card.style.opacity = '0';

                        var rank = document.createElement('div');
                        rank.className = 'winner-rank';
                        rank.textContent = (idx + 1);

                        var nameEl = document.createElement('div');
                        nameEl.className = 'winner-name';
                        nameEl.textContent = name;
                        nameEl.title = name;

                        var trophy = document.createElement('div');
                        trophy.className = 'ml-auto text-lg flex-shrink-0';
                        trophy.textContent = idx === 0 ? '\u{1F3C6}' : (idx < 3 ? '\u{2B50}' : '\u{2728}');

                        card.appendChild(rank);
                        card.appendChild(nameEl);
                        card.appendChild(trophy);
                        container.appendChild(card);
                    });

                    resultView.appendChild(container);
                }

                // Fire confetti
                setTimeout(launchConfetti, 200);

                // Add to history (track per round) for current form
                prevRounds.push(winners.slice());
                winners.forEach(function(name) {
                    if (allPrevWinners.indexOf(name) === -1) allPrevWinners.push(name);
                });
                // persist into per-form storage if we have a uuid
                if (currentFormUuid) {
                    prevByForm[currentFormUuid] = {
                        allPrevWinners: allPrevWinners.slice(),
                        prevRounds: prevRounds.slice()
                    };
                }
                renderPrevWinners();
            }

            function renderPrevWinners() {
                if (!currentFormUuid || allPrevWinners.length === 0) {
                    prevSection.classList.add('hidden');
                    return;
                }
                prevSection.classList.remove('hidden');
                document.getElementById('prevWinnersCount').textContent = allPrevWinners.length;
                prevList.innerHTML = '';

                // Group by rounds
                var roundsData = [];
                prevRounds.forEach(function(round, rIdx) {
                    roundsData.push({ round: rIdx + 1, names: round });
                });

                if (roundsData.length > 0) {
                    roundsData.forEach(function(rd) {
                        // Round header
                        var roundHeader = document.createElement('div');
                        roundHeader.className = 'flex items-center gap-2 mb-2' + (rd.round > 1 ? ' mt-3' : '');
                        roundHeader.innerHTML = '<div style="height:1px; flex:1; background:#e5e7eb;"></div>' +
                            '<span class="text-xs font-semibold px-2" style="color: var(--color-gray-dark);">\u0e23\u0e2d\u0e1a\u0e17\u0e35\u0e48 ' + rd.round + '</span>' +
                            '<div style="height:1px; flex:1; background:#e5e7eb;"></div>';
                        prevList.appendChild(roundHeader);

                        // Names as compact badges
                        var badgeContainer = document.createElement('div');
                        badgeContainer.className = 'flex flex-wrap gap-1.5';
                        rd.names.forEach(function(name) {
                            var badge = document.createElement('span');
                            badge.className = 'prev-winner-badge';
                            badge.title = name;
                            badge.textContent = name;
                            badgeContainer.appendChild(badge);
                        });
                        prevList.appendChild(badgeContainer);
                    });
                }
            }

            clearBtn.addEventListener('click', function() {
                if (currentFormUuid) {
                    prevByForm[currentFormUuid] = { allPrevWinners: [], prevRounds: [] };
                }
                allPrevWinners = [];
                prevRounds = [];
                renderPrevWinners();
                resetView();
            });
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
