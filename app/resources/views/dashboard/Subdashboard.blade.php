{{--
    Subdashboard UI - Refactored Version
    ใช้ partials และ external JS/CSS เพื่อลดขนาดไฟล์
--}}

@extends('Layouts.MainLayout')

@push('css')
<link rel="stylesheet" href="{{ asset('css/subdashboard.css') }}">
@endpush

@section('content')
    <div class="space-y-6 pr-2" id="subdashboard-container" style="max-height: calc(100vh - 140px); height: calc(100vh - 140px); overflow-y: auto;">
        
        {{-- Header Section --}}
        <div class="rounded-lg p-6 flex items-center justify-between text-gray-900 shadow-md mb-6 border border-black relative"
            style="background-color: var(--color-third);">
            
            {{-- ปุ่มกลับ (ซ้าย) --}}
            <div class="flex-shrink-0">
                <a href="{{ route('Form.list') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-flex items-center gap-2"
                    style="background-color: var(--color-primary);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    กลับ
                </a>
            </div>

            {{-- ชื่อแบบประเมิน (กลาง) --}}
            <div class="absolute left-1/2 transform -translate-x-1/2">
                <h2 class="text-xl font-bold text-white text-center whitespace-nowrap">{{ $surveyName ?? 'ชื่อแบบประเมิน' }}</h2>
            </div>

            {{-- Kebab Menu (ขวา) --}}
            <div class="flex-shrink-0 relative">
                <button id="kebabMenuBtn" type="button"
                    class="p-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition-colors focus:outline-none"
                    style="background-color: var(--color-primary);"
                    aria-label="เมนูเพิ่มเติม">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                    </svg>
                </button>
                
                {{-- Dropdown Menu --}}
                <div id="kebabDropdown" class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                    <a href="{{ isset($formUuid) ? route('Form.users', $formUuid) : route('user.form') }}"
                        class="flex items-center gap-3 px-4 py-2 text-gray-900 hover:bg-gray-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="font-medium">ผู้ทำ</span>
                    </a>
                    @if($canEdit && $editUrl)
                        <a href="{{ $editUrl }}"
                            class="flex items-center gap-3 px-4 py-2 text-gray-900 hover:bg-gray-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span class="font-medium">แก้ไข</span>
                        </a>
                    @else
                        <button id="editDeniedBtn" type="button"
                            class="flex items-center gap-3 px-4 py-2 text-gray-900 hover:bg-gray-100 transition-colors w-full text-left"
                            data-current-role="{{ $currentUserRole }}" 
                            data-owner-role="{{ $formOwnerRole }}" 
                            data-locked-by-responses="{{ $lockedByResponses ? 'true' : 'false' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span class="font-medium">แก้ไข</span>
                        </button>
                    @endif
                    {{-- โคลนแบบประเมิน --}}
                    <form id="cloneForm" action="{{ isset($formUuid) ? route('Form.clone', $formUuid) : '#' }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-3 px-4 py-2 text-gray-900 hover:bg-gray-100 transition-colors w-full text-left">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span class="font-medium">โคลนแบบประเมิน</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="border border-black rounded-lg p-6 text-left bg-white">
                <div class="text-gray-500 text-sm mb-2">จำนวนผู้ทำทั้งหมด</div>
                <div class="text-2xl font-bold">{{ $respondents ?? 0 }} / {{ $quota ?? 100 }} คน</div>
            </div>
            <div class="bg-white border border-black rounded-lg p-6 text-left">
                <div class="text-gray-500 text-sm mb-2">วันที่ปิด</div>
                <div class="text-2xl font-bold">{{ $createdDate ?? '-' }}</div>
            </div>
            <div class="bg-white border border-black rounded-lg p-6 text-left">
                <div class="text-gray-500 text-sm mb-2">อัตราการตอบกลับ</div>
                <div class="text-2xl font-bold">{{ $responseRate ?? 0 }}%</div>
            </div>
        </div>

        @php
            $hasColumn = false;
            $hasPie = false;
            $hasBar = false;
            if (isset($questionTypes) && is_array($questionTypes)) {
                $colTypes = ['radio','select','boolean','rating'];
                $pieTypes = ['checkbox','multiselect'];
                $barTypes = ['ranking'];
                $hasColumn = (count(array_intersect($questionTypes, $colTypes)) > 0);
                $hasPie = (count(array_intersect($questionTypes, $pieTypes)) > 0);
                $hasBar = (count(array_intersect($questionTypes, $barTypes)) > 0);
            }
        @endphp

        {{-- Column Chart (Radio, Select, Boolean, Rating) --}}
        @if($hasColumn)
            <div class="grid grid-cols-1 gap-4 mb-6">
                @include('dashboard.partials.column-chart')
            </div>
        @endif

        {{-- Pie Chart (Checkbox, Multi Select) --}}
        @if($hasPie)
            <div class="grid grid-cols-1 gap-4 mb-6">
                @include('dashboard.partials.pie-chart')
            </div>
        @endif

        {{-- Bar Chart (Ranking) --}}
        @if($hasBar)
            <div class="grid grid-cols-1 gap-4 mb-6">
                @include('dashboard.partials.bar-chart')
            </div>
        @endif
    </div>

    {{-- Modal --}}
    @include('dashboard.partials.modal')
    
    {{-- Loading Overlay --}}
    @include('Loading')
@endsection

@push('scripts')
<script src="{{ asset('js/subdashboard-charts.js') }}"></script>
<script>
    // Show loading immediately
    (function() {
        var overlay = document.getElementById('loading-overlay');
        if (overlay) overlay.classList.remove('hidden');
    })();
    
    document.addEventListener('DOMContentLoaded', function() {
        const graphUrl = '{{ route('Form.subdashboard.graph', $formUuid ?? '') }}';
        
        // Track chart initialization completion
        let chartsToLoad = 0;
        let chartsLoaded = 0;
        
        @if(!empty($hasColumn))
            chartsToLoad++;
        @endif
        @if(!empty($hasPie))
            chartsToLoad++;
        @endif
        @if(!empty($hasBar))
            chartsToLoad++;
        @endif
        
        function onChartLoaded() {
            chartsLoaded++;
            if (chartsLoaded >= chartsToLoad && typeof hideLoading === 'function') {
                hideLoading();
            }
        }
        
        // Initialize charts with callback
        @if(!empty($hasColumn))
            initColumnChart(graphUrl, onChartLoaded);
        @endif
        @if(!empty($hasPie))
            initPieChart(graphUrl, onChartLoaded);
        @endif
        @if(!empty($hasBar))
            initBarChart(graphUrl, onChartLoaded);
        @endif
        
        // If no charts to load, hide loading immediately
        if (chartsToLoad === 0 && typeof hideLoading === 'function') {
            hideLoading();
        }
        
        initEditDeniedHandler();
        
        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        } else if (typeof window.recreateLucide === 'function') {
            window.recreateLucide();
        }

        // Kebab Menu Toggle
        const kebabBtn = document.getElementById('kebabMenuBtn');
        const kebabDropdown = document.getElementById('kebabDropdown');
        
        if (kebabBtn && kebabDropdown) {
            kebabBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                kebabDropdown.classList.toggle('hidden');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!kebabBtn.contains(e.target) && !kebabDropdown.contains(e.target)) {
                    kebabDropdown.classList.add('hidden');
                }
            });
            
            // Close dropdown on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    kebabDropdown.classList.add('hidden');
                }
            });
        }
    });
</script>
@endpush
