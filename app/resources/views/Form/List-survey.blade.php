@extends('Layouts.MainLayout')

@section('title', 'แบบสำรวจ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/list-survey.css') }}?v={{ time() }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>
<title>รายการ</title>





@section('content')

    <div class="fillter items-center gap-3 w-full md:w-auto inline-block">
        <div class="relative ">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
                <span class="sr-only">Search icon</span>
            </div>
            <input type="text" id="search"
                class="block w-full p-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500  dark:border-gray-600 dark:placeholder-gray-400 dark:text-black dark:focus:ring-blue-500 dark:focus:border-blue-500"
                placeholder="Search...">
        </div>


        <div class="yellobtn flex justify-end">

            <button id="dropdownStatusButton" data-dropdown-toggle="dropdownStatus" data-dropdown-delay="500"
                class="inline-flex items-center justify-center text-black bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
                type="button">
                สถานะ
                <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 9-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown menu -->
            <div id="dropdownStatus"
                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownStatusButton">
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded"><span
                                class="dot small green"></span>ใช้งาน</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded"><span
                                class="dot small orange"></span>รอดำเนินการ</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded"><span
                                class="dot small red"></span>ปิดใช้งาน</a>
                    </li>

                </ul>
            </div>


            <button id="dropdownDelayButton" data-dropdown-toggle="dropdownDelay" data-dropdown-delay="500"
                class="inline-flex items-center justify-center text-black bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
                type="button">
                ลำดับ
                <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 9-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown menu -->
            <div id="dropdownDelay"
                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownDelayButton">
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Dashboard</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Settings</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Earnings</a>
                    </li>
                    <li>
                        <a href="#"
                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Sign
                            out</a>
                    </li>
                </ul>
            </div>


            <button type="button" id="createBtn" onclick="location.href='{{ route('Form.create') }}'"
                class="px-6 py-1.5   flex items-center gap-2 cursor-pointer">
                <i data-lucide="circle-plus" class="w-4 h-4"></i> สร้างแบบประเมิน
            </button>
        </div>
    </div>




    <div class="total my-4 text-corlor-secondary flex justify-between items-center">
        @php
            $surveysCollection = collect($surveys ?? []);
            $total = $surveysCollection->count();
            $activeCount = $surveysCollection->where('status', 'active')->count();
            $pendingCount = $surveysCollection->where('status', 'pending')->count();
            $inactiveCount = $surveysCollection->where('status', 'inactive')->count();
        @endphp
        <div>ทั้งหมด : {{ $total }} รายการ</div>
        <div class="status-grid inline-grid grid-cols-3 gap-4">
            <div><span class="dot small green"></span>ใช้งาน ({{ $activeCount }})</div>
            <div><span class="dot small orange"></span>รอดำเนินการ ({{ $pendingCount }})</div>
            <div><span class="dot small red"></span>ไม่ใช้งาน ({{ $inactiveCount }})</div>
        </div>
    </div>

    <!-- survey cards grid (dynamic) -->
    <div class="survey-grid my-6">
        @if($surveysCollection->isEmpty())
            <div class="empty-state p-6 bg-white rounded-base border border-default">ยังไม่มีแบบสำรวจ</div>
        @else
            @foreach($surveysCollection as $survey)
                @php
                    $status = $survey->status ?? ($survey['status'] ?? 'pending');
                    $class = $status === 'active' ? 'status-green' : ($status === 'inactive' ? 'status-red' : 'status-orange');
                    $name = $survey->title ?? $survey->name ?? 'ไม่ระบุชื่อ';
                    $created = $survey->created_at ?? $survey->createdAt ?? '-';
                    $end = $survey->end_date ?? $survey->endDate ?? '-';
                    $participants = $survey->participants_count ?? $survey->participants ?? $survey->participantsCount ?? '-';
                    $owner = optional($survey->owner)->name ?? $survey->owner_name ?? $survey->created_by ?? '-';
                @endphp
                <div class="survey-card {{ $class }}">
                    <div class="status-dot" title="{{ $status }}"></div>
                    <h4 class="card-title">{{ $name }}</h4>
                    <div class="card-content">
                        <div class="card-row">
                            <div class="label">สร้างเมื่อ</div>
                            <div class="value">{{ $created }}</div>
                        </div>
                        <div class="card-row">
                            <div class="label">หมดเวลา</div>
                            <div class="value">{{ $end }}</div>
                        </div>
                        <div class="card-row">
                            <div class="label">จำนวนผู้ร่วม</div>
                            <div class="value">{{ $participants }}</div>
                        </div>
                        <div class="card-row">
                            <div class="label">สร้างโดย</div>
                            <div class="value">{{ $owner }}</div>
                        </div>
                    </div>
                    <button class="share-btn" aria-label="share"><i data-lucide="share-2"></i></button>
                </div>
            @endforeach
        @endif
    </div>






    <script>
        lucide.createIcons();
    </script>


@endsection