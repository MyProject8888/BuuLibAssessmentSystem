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
        <div class="rounded-lg p-6 flex flex-col md:flex-row items-center justify-between text-gray-900 shadow-md mb-6 border border-black"
            style="background-color: var(--color-third);">
            <div>
                <h2 class="text-xl font-bold text-white">{{ $surveyName ?? 'ชื่อแบบประเมิน' }}</h2>
            </div>
            <div class="flex space-x-2 mt-4 md:mt-0">
                <a href="{{ route('Form.list') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 transition-colors"
                    style="background-color: var(--color-primary);">กลับ</a>
                <a href="{{ isset($formUuid) ? route('Form.users', $formUuid) : route('user.form') }}"
                    class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                    style="background-color: var(--color-primary);">
                    <i data-lucide="user" class="w-4 h-4 mr-1"></i> ผู้ทำ
                </a>
                @if($canEdit && $editUrl)
                    <a href="{{ $editUrl }}"
                        class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                        style="background-color: var(--color-primary);">
                        <i data-lucide="pencil" class="w-4 h-4 mr-1"></i> แก้ไข
                    </a>
                @else
                    <button id="editDeniedBtn"
                        class="px-4 py-2 border border-gray-300 rounded-lg font-semibold hover:bg-gray-100 flex items-center transition-colors"
                        style="background-color: var(--color-primary);"
                        data-current-role="{{ $currentUserRole }}" 
                        data-owner-role="{{ $formOwnerRole }}" 
                        data-locked-by-responses="{{ $lockedByResponses ? 'true' : 'false' }}">
                        <i data-lucide="pencil" class="w-4 h-4 mr-1"></i> แก้ไข
                    </button>
                @endif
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
@endsection

@push('scripts')
<script src="{{ asset('js/subdashboard-charts.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const graphUrl = '{{ route('Form.subdashboard.graph', $formUuid ?? '') }}';
        
        // Initialize charts
        @if(!empty($hasColumn))
            initColumnChart(graphUrl);
        @endif
        @if(!empty($hasPie))
            initPieChart(graphUrl);
        @endif
        @if(!empty($hasBar))
            initBarChart(graphUrl);
        @endif
        initEditDeniedHandler();
        
        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        } else if (typeof window.recreateLucide === 'function') {
            window.recreateLucide();
        }
    });
</script>
@endpush
