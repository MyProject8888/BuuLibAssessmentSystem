@extends('Layouts.MainLayout')

@section('content')

<!-- Load shared color variables (root.css) so this view uses the same palette -->
<link rel="stylesheet" href="{{ asset('css/root.css') }}">

<style>
/* Map some local selectors and utility classes to the color variables defined in root.css.
   This ensures the page uses the centralized palette while keeping existing layout and Tailwind classes. */

/* Override Tailwind arbitrary background [#FFD700] to use --color-primary */
.bg-\[\#FFD700\], .bg-\[\#ffd700\] {
    background-color: var(--color-primary) !important;
    color: #000 !important;
}

/* Table header in preview modal */
#importPreviewHead th {
    background-color: var(--color-primary) !important;
    color: #000 !important;
}

/* Status / success and danger colors should follow variables */
.text-green-600 { color: var(--color-success) !important; }
.bg-green-50 { background-color: rgba(34,197,94,0.06) !important; }
.text-red-600 { color: var(--color-danger) !important; }

/* Modal backdrops use a semi-opaque overlay; preserve behavior but allow variable tweak */
#importUserBackdrop, #importErrorBackdrop, #importPreviewBackdrop, #importSuccessBackdrop {
    background-color: rgba(0,0,0,0.5);
}

/* Ensure primary-colored buttons using inline or custom classes follow variable */
.btn-primary {
    background-color: var(--color-primary);
    border-color: var(--color-primary);
}

</style>

<div class="mx-4 sm:mx-6 md:mx-8 my-1 flex flex-col gap-1 p-1" >

    <!-- Filter Section: กล่องค้นหา + ปุ่มตัวกรอง (role, status, user type, import, add) -->
    <div class="p-4">
           <div class="rounded-lg shadow-md p-4 flex flex-col md:flex-row items-center gap-4"
               style="background-color: var(--color-third); border-radius: 0.5rem;">
            <form action="{{ route('users') }}" method="GET" class="w-full md:w-2/3">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full h-12 pl-11 pr-4 rounded-full text-sm bg-white placeholder-gray-400 focus:outline-none" placeholder="ค้นหาชื่อหรืออีเมล">

                    <input type="hidden" name="role_id" value="{{ request('role_id') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="user_type" value="{{ request('user_type') }}">
                </div>
            </form>

            <div class="flex items-center gap-2 w-full md:w-1/3 justify-end">
                <div class="hidden sm:flex items-center gap-2">
                    <div class="relative">
                        <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="btn-primary text-xs px-3 py-2 rounded">
                            <span class="truncate mr-2">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
                            <svg class="w-4 h-4 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <div id="roleDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
                            <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 19">
                                            <path d="M14.5 0A3.987 3.987 0 0 0 11 2.1a4.977 4.977 0 0 1 3.9 5.858A3.989 3.989 0 0 0 14.5 0ZM9 13h2a4 4 0 0 1 4 4v2H5v-2a4 4 0 0 1 4-4Z"/>
                                            <path d="M5 19h10v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2ZM5 7a5.008 5.008 0 0 1 4-4.9 3.988 3.988 0 1 0-3.9 5.859A4.974 4.974 0 0 1 5 7Zm5 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                        </svg>
                                        ทั้งหมด
                                    </a>
                                </li>
                                @foreach($roles as $role)
                                <li>
                                    <a href="{{ route('users', ['role_id' => $role->Role_id, 'search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        @if($role->Role_name == 'Super Admin')
                                        <svg class="w-4 h-4 mr-2 text-purple-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="m7.164 3.805-4.475.38L.327 6.546a1.114 1.114 0 0 0 .63 1.89l3.2.375 3.007-5.006ZM11.092 15.9l.472 3.14a1.114 1.114 0 0 0 1.89.63l2.36-2.362.38-4.475-5.102 3.067Zm8.617-14.283A1.613 1.613 0 0 0 18.383.291c-1.913-.33-5.811-.736-7.556 1.01-1.98 1.98-6.172 9.491-7.477 11.869a1.1 1.1 0 0 0 .193 1.316l.986.985.985.986a1.1 1.1 0 0 0 1.316.193c2.378-1.3 9.889-5.5 11.869-7.477 1.746-1.745 1.34-5.643 1.01-7.556Zm-3.873 6.268a2.63 2.63 0 1 1-3.72-3.72 2.63 2.63 0 0 1 3.72 3.72Z"/>
                                        </svg>
                                        @elseif($role->Role_name == 'Admin')
                                        <svg class="w-4 h-4 mr-2 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z"/>
                                        </svg>
                                        @else
                                        <svg class="w-4 h-4 mr-2 text-green-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 14 18">
                                            <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                                        </svg>
                                        @endif
                                        {{ $role->Role_name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="relative">
                        <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="btn-primary text-xs px-3 py-2 rounded">
                            <span class="truncate mr-2">
                                @if(request('status') == '1')
                                เปิดใช้งาน
                                @elseif(request('status') == '0')
                                ปิดใช้งาน
                                @else
                                ทุกสถานะ
                                @endif
                            </span>
                            <svg class="w-4 h-4 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <div id="statusDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
                            <ul class="py-2 text-sm text-gray-700">
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                                        </svg>
                                        ทุกสถานะ
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '1', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-green-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                                        </svg>
                                        เปิดใช้งาน
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '0', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z"/>
                                        </svg>
                                        ปิดใช้งาน
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative">
                        <button id="userTypeDropdownButton" data-dropdown-toggle="userTypeDropdown" class="btn-primary text-xs px-3 py-2 rounded">
                            <span class="truncate mr-2">
                                @if(request('user_type') == 'internal')
                                บุคคลภายใน
                                @elseif(request('user_type') == 'external')
                                บุคคลภายนอก
                                @else
                                บัญชีทั้งหมด
                                @endif
                            </span>
                            <svg class="w-4 h-4 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <div id="userTypeDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
                            <ul class="py-2 text-sm text-gray-700">
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 19">
                                            <path d="M14.5 0A3.987 3.987 0 0 0 11 2.1a4.977 4.977 0 0 1 3.9 5.858A3.989 3.989 0 0 0 14.5 0ZM9 13h2a4 4 0 0 1 4 4v2H5v-2a4 4 0 0 1 4-4Z"/>
                                            <path d="M5 19h10v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2ZM5 7a5.008 5.008 0 0 1 4-4.9 3.988 3.988 0 1 0-3.9 5.859A4.974 4.974 0 0 1 5 7Zm5 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                        </svg>
                                        บัญชีทั้งหมด
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'internal']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z"/>
                                        </svg>
                                        บุคคลภายใน
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'external']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-orange-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z"/>
                                        </svg>
                                        บุคคลภายนอก
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <button onclick="showImportModal()" class="btn-primary text-xs px-3 py-2 rounded flex items-center">
                    <svg class="w-4 h-4 mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3"/>
                    </svg>Import
                </button>
                <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="btn-primary text-xs px-3 py-2 rounded">
                    + เพิ่มผู้ใช้ใหม่
                </button>
            </div>
        </div>
    </div>

    <!-- Table Section: แสดงตารางผู้ใช้ -->
    <div class="p-3 sm:p-4 flex-1 flex flex-col">
        <div class="bg-white rounded-lg shadow overflow-hidden w-full">
            <!-- Table wrapper: ให้ scroll ได้ทั้งแนวตั้งและแนวนอน -->
            <div class="overflow-x-auto overflow-y-auto" style="max-height: calc(100vh - 350px); min-height: 300px;">
                <table class="w-full text-sm text-left text-gray-700">
                <!-- Table header: หัวคอลัมน์ คงตำแหน่งด้วย sticky -->
                <thead class="text-xs text-gray-700 uppercase bg-[#FFD700] sticky top-0 z-10">
                    <tr>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ลำดับ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">ชื่อผู้ใช้</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">อีเมล</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 whitespace-nowrap">สิทธิ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">สถานะ</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">บัญชี</th>
                        <th scope="col" class="px-3 sm:px-6 py-3 text-center whitespace-nowrap">จัดการ</th>
                    </tr>
                </thead>

                <!-- Table body: include partial ที่มี rows ของตาราง -->
                <tbody id="userTableBody">
                    @include('User_Management.user_table')
                    <!-- partial: rows และปุ่มจัดการแต่ละรายการ -->
                </tbody>
            </table>
        </div>

        <!-- Pagination: แสดงข้อมูลหน้าและปุ่มเปลี่ยนหน้า -->
        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
            <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
                แสดง {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} จาก {{ $users->total() }} รายการ
            </div>

            @if ($users->hasPages())
            <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
                {{-- Previous Page Link --}}
                @if ($users->onFirstPage())
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
                @else
                <a href="{{ $users->previousPageUrl() }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
                @endif

                {{-- Pagination Elements: แสดงหมายเลขหน้าแบบย่อ --}}
                @php
                $start = max(1, $users->currentPage() - 1);
                $end = min($users->lastPage(), $users->currentPage() + 1);
                @endphp

                @if($start > 1)
                <a href="{{ $users->url(1) }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
                @if($start > 2)
                <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                @endif
                @endif

                @foreach (range($start, $end) as $page)
                @if ($page == $users->currentPage())
                <span
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{
                    $page }}</span>
                @else
                <a href="{{ $users->url($page) }}"
                    class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
                    $page }}</a>
                @endif
                @endforeach

                @if($end < $users->lastPage())
                    @if($end < $users->lastPage() - 1)
                        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                        @endif
                        <a href="{{ $users->url($users->lastPage()) }}"
                            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{
                            $users->lastPage() }}</a>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}"
                            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
                        @else
                        <span
                            class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
                        @endif
            </nav>
            @endif
        </div>
    </div>
</div>

<script>
    /**
     * confirmToggle:
     * - แสดง confirm dialog ก่อนเปลี่ยนสถานะผู้ใช้
     * - ถ้าผู้ใช้กดยืนยัน จะเรียก toggleUserStatus()
     * - ถ้ายกเลิก จะ revert checkbox กลับเป็นสถานะเดิม
     */
    function confirmToggle(checkbox, userId) {
        const willActivate = checkbox.checked;
        const actionText = willActivate ? 'เปิดใช้งาน' : 'ปิดใช้งาน';
        const confirmMsg = `ยืนยันการ${actionText}ผู้ใช้หรือไม่?`;

        if (!window.confirm(confirmMsg)) {
            checkbox.checked = !willActivate; // revert
            return;
        }

        toggleUserStatus(userId, willActivate);
    }

    $(document).ready(function() {
        let timer;

        // Live search: ฟัง event keyup บน input ชื่อ "search"
        $('input[name="search"]').on('keyup', function() {
            clearTimeout(timer);
            let query = $(this).val();
            
            timer = setTimeout(function() {
                // อ่านค่า filter ปัจจุบันก่อนส่ง request
                const role_id = $('input[name="role_id"]').val();
                const status = $('input[name="status"]').val();
                const user_type = $('input[name="user_type"]').val();

                $.ajax({
                    url: "{{ route('users') }}",
                    type: "GET",
                    data: {
                        search: query,
                        role_id: role_id,
                        status: status,
                        user_type: user_type,
                        ajax: true // สำคัญ: แจ้งให้ Controller คืน partial view เท่านั้น (ไม่ส่งทั้งหน้า)
                    },
                    success: function(data) {
                        // แทนที่ tbody ด้วย partial ที่ Controller คืนมา
                        $('#userTableBody').html(data);

                        // Re-initialize Lucide icons หลังจากโหลดข้อมูลใหม่ (ใช้ setTimeout เพื่อให้ DOM render เสร็จก่อน)
                        setTimeout(function() {
                            if (window.lucide && typeof window.lucide.replace === 'function') {
                                window.lucide.replace({ 'stroke-width': 1.5 });
                            }
                            // Re-init Flowbite components ถ้ามี
                            if (typeof initFlowbite === 'function') {
                                initFlowbite();
                            }
                        }, 50);

                        // ซ่อน/แสดง pagination เมื่อค้นหาหรือไม่ค้นหา
                        if (query.length > 0) {
                            $('#paginationContainer').hide();
                        } else {
                            $('#paginationContainer').show();
                        }
                    }
                });
            }, 300); // debounce 300ms เพื่อลดจำนวน request
        });
    });
</script>

<!-- Create User Modal: ฟอร์มเพิ่มผู้ใช้ (ขยายกว้างและ input ใหญ่ขึ้นเพื่อกรอก email ยาวๆ ได้) -->
<div id="createUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static"
    class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4"
    style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-sm sm:max-w-2xl md:max-w-4xl lg:max-w-5xl mx-auto">
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            <!-- Close button -->
            <button type="button"
                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center"
                data-modal-hide="createUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            <div class="px-6 py-6 sm:px-8 sm:py-8 lg:px-10">
                <h3 class="mb-6 text-lg sm:text-xl font-bold text-gray-900">เพิ่มผู้ใช้ใหม่</h3>
                <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Username --}}
                    <div class="space-y-2">
                        <label for="User_name" class="block text-sm font-medium text-gray-700">ชื่อผู้ใช้</label>
                        <input type="text" name="User_name" id="User_name"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="กรอกชื่อผู้ใช้" required>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label for="User_Email" class="block text-sm font-medium text-gray-700">อีเมล</label>
                        <input type="email" name="User_Email" id="User_Email"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="example@email.com" required>
                    </div>

                    {{-- Password --}}
                    <div class="space-y-2">
                        <label for="User_password" class="block text-sm font-medium text-gray-700">รหัสผ่าน</label>
                        <input type="password" name="User_password" id="User_password"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="กรอกรหัสผ่าน" required>
                    </div>

                    {{-- Role & User type (สองคอลัมน์) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="Role_id" class="block text-sm font-medium text-gray-700">สิทธิ์การใช้งาน</label>
                            <select name="Role_id" id="Role_id"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกสิทธิ์</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="User_type" class="block text-sm font-medium text-gray-700">ประเภทบัญชี</label>
                            <select name="User_type" id="User_type"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกประเภท</option>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="w-full mt-6 text-black bg-[#FFD700] hover:bg-yellow-500 active:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-semibold rounded-lg text-base py-3 transition-colors duration-200">บันทึกข้อมูล</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal: ฟอร์มแก้ไข (เหมือน create แต่มีค่าเริ่มต้น และส่งไปยัง route update) -->
<div id="editUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static"
    class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4"
    style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-sm sm:max-w-2xl md:max-w-4xl lg:max-w-5xl mx-auto">
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            <!-- Close button -->
            <button type="button"
                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                data-modal-hide="editUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            <div class="px-6 py-6 sm:px-8 sm:py-8 lg:px-10">
                <h3 class="mb-6 text-lg sm:text-xl font-bold text-gray-900">แก้ไขข้อมูลผู้ใช้</h3>
                <form id="editUserForm" action="" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="User_id" id="edit_User_id">

                    {{-- Username --}}
                    <div class="space-y-2">
                        <label for="edit_User_name" class="block text-sm font-medium text-gray-700">ชื่อผู้ใช้</label>
                        <input type="text" name="User_name" id="edit_User_name"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="กรอกชื่อผู้ใช้" required>
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label for="edit_User_Email" class="block text-sm font-medium text-gray-700">อีเมล</label>
                        <input type="email" name="User_Email" id="edit_User_Email"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="example@email.com" required>
                    </div>

                    {{-- New password (optional) --}}
                    <div class="space-y-2">
                        <label for="edit_User_password"
                            class="block text-sm font-medium text-gray-700">รหัสผ่านใหม่</label>
                        <input type="password" name="User_password" id="edit_User_password"
                            class="form-input h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="เว้นว่างถ้าไม่ต้องการเปลี่ยน">
                    </div>

                    {{-- Role & User type --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="edit_Role_id"
                                class="block text-sm font-medium text-gray-700">สิทธิ์การใช้งาน</label>
                            <select name="Role_id" id="edit_Role_id"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกสิทธิ์</option>
                                @foreach($roles as $role)
                                <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label for="edit_User_type"
                                class="block text-sm font-medium text-gray-700">ประเภทบัญชี</label>
                            <select name="User_type" id="edit_User_type"
                                class="form-select h-12 px-4 text-base w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                required>
                                <option value="">เลือกประเภท</option>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="w-full mt-6 text-black bg-[#FFD700] hover:bg-yellow-500 active:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-semibold rounded-lg text-base py-3 transition-colors duration-200">บันทึกการแก้ไข</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import User Modal Backdrop -->
<div id="importUserBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 9998; background-color: rgba(17, 24, 39, 0.5);" onclick="hideImportModal()"></div>

<!-- Import User Modal (file upload) -->
<div id="importUserModal" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4 pointer-events-none"
    style="z-index: 9999;">
    <div class="relative w-full max-w-xs sm:max-w-sm md:max-w-md mx-auto pointer-events-auto"
        onclick="event.stopPropagation()">
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            <button type="button"
                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center z-10"
                onclick="hideImportModal()">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-6 py-6 text-center">
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 20 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                </svg>
                <h3 class="mb-4 text-lg font-medium text-gray-900">นำเข้าข้อมูลผู้ใช้</h3>
                <p class="mb-5 text-sm text-gray-500">อัปโหลดไฟล์ Excel (.xlsx, .xls) หรือ CSV เพื่อนำเข้าข้อมูลผู้ใช้
                </p>

                <form id="importForm" action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data"
                    onsubmit="return false;">
                    @csrf
                    <div class="mb-4">
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="upload-placeholder">
                                <svg class="w-8 h-8 mb-2 text-gray-500" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                </svg>
                                <p class="mb-1 text-sm text-gray-500"><span
                                        class="font-semibold">คลิกเพื่อเลือกไฟล์</span></p>
                                <p class="text-xs text-gray-500">.xlsx, .xls, .csv (สูงสุด 10MB)</p>
                            </div>
                            <div class="hidden flex-col items-center justify-center pt-5 pb-6" id="file-selected">
                                <svg class="w-8 h-8 mb-2 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="mb-1 text-sm text-gray-700 font-semibold" id="file-name"></p>
                            </div>
                            <input id="import-file-input" name="file" type="file" class="hidden"
                                accept=".xlsx,.xls,.csv" required onchange="handleFileSelect(this)">
                        </label>
                    </div>

                    <input type="hidden" id="import-token" name="token" value="">

                    <div class="flex justify-center gap-3">
                        <a href="{{ route('users.template') }}"
                            class="py-2.5 px-5 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Template
                        </a>
                        <!-- Loading indicator (hidden by default) -->
                        <div id="importLoading" class="hidden py-2.5 px-5 text-sm font-medium text-gray-700">
                            <svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            กำลังโหลด Preview...
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import Preview Modal Backdrop -->
<div id="importPreviewBackdrop" class="hidden fixed inset-0"
    style="z-index: 9999; background-color: rgba(0, 0, 0, 0.6);"></div>

<!-- Import Preview Modal -->
<div id="importPreviewModal" class="hidden fixed inset-0 flex items-center justify-center p-4" style="z-index: 10000;">
    <div class="bg-white rounded-lg max-w-3xl w-full p-4 shadow-xl">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-bold text-lg">Preview จากไฟล์</h3>
            <button type="button" onclick="closePreview()"
                class="text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
        </div>
        <div class="overflow-auto max-h-80 border rounded">
            <table class="min-w-full text-sm" id="importPreviewTable">
                <thead id="importPreviewHead" class="bg-[#FFD700] text-black"></thead>
                <tbody id="importPreviewBody"></tbody>
            </table>
        </div>
        <div class="mt-4 flex justify-end gap-3">
            <button type="button" onclick="cancelImportPreview()"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium">ยกเลิก</button>
            <button type="button" id="confirmImportBtn" onclick="confirmImport()"
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">ยืนยันนำเข้า</button>
        </div>
    </div>
</div>

<!-- Import Success Modal Backdrop -->
<div id="importSuccessBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeImportSuccessModal()"></div>

<!-- Import Success Modal -->
<div id="importSuccessModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        <!-- Close button -->
        <button type="button" onclick="closeImportSuccessModal()"
            class="absolute top-3 right-3 text-white hover:text-gray-200 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <!-- Header with icon -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-8 text-center relative">
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-white text-xl font-bold">นำเข้าข้อมูลสำเร็จ</h3>
        </div>

        <!-- Content -->
        <div class="px-6 py-6">
            <div id="importSuccessContent" class="text-center">
                <!-- Dynamic content will be inserted here -->
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 pb-6 flex justify-center">
            <button type="button" onclick="closeImportSuccessModal()"
                class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                ตกลง
            </button>
        </div>
    </div>
</div>

<!-- Import Error Modal Backdrop -->
<div id="importErrorBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeImportErrorModal()"></div>

<!-- Import Error Modal -->
<div id="importErrorModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        <!-- Close button -->
        <button type="button" onclick="closeImportErrorModal()"
            class="absolute top-3 right-3 text-white hover:text-gray-200 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <!-- Header with icon -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-white text-xl font-bold">เกิดข้อผิดพลาด</h3>
        </div>

        <!-- Content -->
        <div class="px-6 py-6">
            <div id="importErrorContent" class="text-center">
                <!-- Dynamic content will be inserted here -->
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 pb-6 flex justify-center gap-3">
            <button type="button" onclick="closeImportErrorModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ปิด
            </button>
            <button type="button" onclick="closeImportErrorAndRetry()"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                ลองใหม่
            </button>
        </div>
    </div>
</div>

<!-- Delete Confirm Modal Backdrop -->
<div id="deleteConfirmBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeDeleteConfirmModal()"></div>

<!-- Delete Confirm Modal -->
<div id="deleteConfirmModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        <!-- Header with icon -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                </svg>
            </div>
            <h3 class="text-white text-xl font-bold">ยืนยันการลบผู้ใช้</h3>
        </div>

        <!-- Content -->
        <div class="px-6 py-6">
            <div class="text-center">
                <p class="text-gray-600 mb-4">คุณต้องการลบผู้ใช้นี้หรือไม่?</p>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 14 18">
                            <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                        </svg>
                        <span id="deleteUserName" class="font-semibold text-red-700"></span>
                    </div>
                </div>
                <p class="text-sm text-gray-500">การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 pb-6 flex justify-center gap-3">
            <button type="button" onclick="closeDeleteConfirmModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ยกเลิก
            </button>
            <form id="deleteUserForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                    ยืนยันลบ
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    /**
     * handleFileSelect: เมื่อเลือกไฟล์แล้วจะทำ preview อัตโนมัติทันที
     */
    function handleFileSelect(input) {
        const placeholder = document.getElementById('upload-placeholder');
        const fileSelected = document.getElementById('file-selected');
        const fileName = document.getElementById('file-name');
        const loadingIndicator = document.getElementById('importLoading');
        
        if (input.files && input.files[0]) {
            // แสดงชื่อไฟล์
            placeholder.classList.add('hidden');
            fileSelected.classList.remove('hidden');
            fileSelected.classList.add('flex');
            fileName.textContent = input.files[0].name;
            
            // แสดง loading และเริ่ม preview อัตโนมัติ
            loadingIndicator.classList.remove('hidden');
            doPreview(input);
        } else {
            placeholder.classList.remove('hidden');
            fileSelected.classList.add('hidden');
            fileSelected.classList.remove('flex');
            loadingIndicator.classList.add('hidden');
        }
    }

    /**
     * doPreview: ส่งไฟล์ไป preview endpoint และแสดงผล
     */
    function doPreview(input) {
        const loadingIndicator = document.getElementById('importLoading');
        
        if (!input.files.length) {
            loadingIndicator.classList.add('hidden');
            return;
        }
        
        const fd = new FormData();
        fd.append('file', input.files[0]);

        fetch("{{ route('users.import.preview') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: fd
        })
        .then(async res => {
            if (!res.ok) {
                const json = await res.json().catch(()=>null);
                throw new Error((json && json.error) ? json.error : 'ไม่สามารถอ่านไฟล์ได้');
            }
            return res.json();
        })
        .then(data => {
            loadingIndicator.classList.add('hidden');
            document.getElementById('import-token').value = data.token;
            renderPreviewTable(data.headers, data.preview);
            // ปิด Import modal และเปิด Preview Modal
            hideImportModal();
            showPreviewModal();
        })
        .catch(err => {
            loadingIndicator.classList.add('hidden');
            alert(err.message || 'เกิดข้อผิดพลาดขณะอ่านไฟล์');
            input.value = '';
            // reset UI
            const placeholder = document.getElementById('upload-placeholder');
            const fileSelected = document.getElementById('file-selected');
            placeholder.classList.remove('hidden');
            fileSelected.classList.add('hidden');
            fileSelected.classList.remove('flex');
        });
    }

    function renderPreviewTable(headers, preview) {
        const thead = document.getElementById('importPreviewHead');
        const tbody = document.getElementById('importPreviewBody');
        thead.innerHTML = '<tr>' + headers.map(h => `<th class="px-3 py-2 border text-left font-semibold">${h}</th>`).join('') + '<th class="px-3 py-2 border font-semibold">ข้อมูลที่ต้องใช้</th></tr>';
        tbody.innerHTML = preview.map(r => {
            const cols = headers.map(h => `<td class="px-3 py-2 border bg-white">${(r.data[h] ?? '')}</td>`).join('');
            const status = r.valid 
                ? `<td class="px-3 py-2 border bg-green-50 text-green-600 font-medium">ข้อมูลถูกต้อง</td>` 
                : `<td class="px-3 py-2 border bg-red-50 text-red-600">${r.errors.join('; ')}</td>`;
            return `<tr>${cols}${status}</tr>`;
        }).join('');
    }

    function hideImportModal() {
        console.log('hideImportModal called');
        // ปิด Import modal และ backdrop
        const importModal = document.getElementById('importUserModal');
        const importBackdrop = document.getElementById('importUserBackdrop');
        
        if (importModal) {
            importModal.classList.add('hidden');
            importModal.setAttribute('aria-hidden', 'true');
            console.log('importModal hidden');
        }
        if (importBackdrop) {
            importBackdrop.classList.add('hidden');
            console.log('importBackdrop hidden');
        }
        
        // คืนค่า body overflow เฉพาะเมื่อไม่มี modal อื่นที่ยังเปิดอยู่
        const otherVisibleFixed = Array.from(document.querySelectorAll('.fixed.inset-0'))
            .some(el => {
                if (!el.id) return !el.classList.contains('hidden');
                // ignore our import-related elements
                const id = el.id.toLowerCase();
                if (id.includes('importuser') || id.includes('importpreview') || id.includes('importerror')) return false;
                return !el.classList.contains('hidden');
            });
        if (!otherVisibleFixed) {
            document.body.classList.remove('overflow-hidden', 'modal-open');
            document.documentElement.classList.remove('overflow-hidden');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

        console.log('hideImportModal completed');
    }
    
    /**
     * removeAllBackdrops: ลบ backdrop ทั้งหมดที่อาจค้างอยู่ - AGGRESSIVE VERSION
     */
    function removeAllBackdrops() {
        console.log('removeAllBackdrops called');

        // ซ่อนองค์ประกอบที่เกี่ยวข้องกับการนำเข้าเท่านั้น (ไม่ไปลบ backdrop ของ Flowbite หรือ modal อื่นๆ)
        ['importSuccessModal','importSuccessBackdrop','importErrorModal','importErrorBackdrop','importPreviewModal','importPreviewBackdrop','importUserModal','importUserBackdrop']
            .forEach(id => {
                const el = document.getElementById(id);
                if (el) el.classList.add('hidden');
            });

        // คืนค่า body overflow เฉพาะเมื่อไม่มี modal อื่นที่ยังเปิดอยู่
        const anyOtherVisible = Array.from(document.querySelectorAll('.fixed.inset-0'))
            .some(el => {
                if (!el.id) return !el.classList.contains('hidden');
                const id = el.id.toLowerCase();
                // ignore import-related ids
                if (id.includes('importuser') || id.includes('importpreview') || id.includes('importerror')) return false;
                return !el.classList.contains('hidden');
            });

        if (!anyOtherVisible) {
            document.body.classList.remove('overflow-hidden', 'modal-open');
            document.documentElement.classList.remove('overflow-hidden');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

        console.log('removeAllBackdrops completed');
    }

    function showImportModal() {
        const importBackdrop = document.getElementById('importUserBackdrop');
        const importModal = document.getElementById('importUserModal');
        if (importBackdrop) importBackdrop.classList.remove('hidden');
        if (importModal) {
            importModal.classList.remove('hidden');
            importModal.setAttribute('aria-hidden', 'false');
        }
    }

    /**
     * showAlert: แสดง alert ด้านบนของหน้า
     */
    function showAlert(alertHtml) {
        // หา container สำหรับ alert หรือสร้างใหม่ถ้ายังไม่มี
        let container = document.getElementById('alert-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'alert-container';
            container.className = 'fixed top-20 right-4 z-[9999] flex flex-col gap-2 max-w-md';
            document.body.appendChild(container);
        }
        container.insertAdjacentHTML('beforeend', alertHtml);
        
        // Auto-remove alert after 5 seconds
        setTimeout(() => {
            const alert = container.querySelector('[data-alert]');
            if (alert) alert.remove();
        }, 5000);
    }

    /**
     * showSuccessAlert: แสดง success alert
     */
    function showSuccessAlert(message) {
        const alertHtml = `
            <div class="bg-white border-l-4 border-green-500 rounded-lg p-4 flex items-start justify-between gap-3" role="alert" data-alert style="box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15); background-color: rgba(255, 255, 255, 0.98);">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-green-800">สำเร็จ!</p>
                        <p class="text-sm text-green-700">${message}</p>
                    </div>
                </div>
                <button type="button" class="text-green-500 hover:text-green-700" onclick="this.closest('[data-alert]').remove()" aria-label="ปิดการแจ้งเตือน">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        `;
        showAlert(alertHtml);
    }

    /**
     * loadUsers: โหลดข้อมูล users ใหม่ผ่าน AJAX
     */
    function loadUsers() {
        $.ajax({
            url: "{{ route('users') }}",
            type: "GET",
            data: {
                search: $('input[name="search"]').val() || '',
                role_id: $('input[name="role_id"]').val() || '',
                status: $('input[name="status"]').val() || '',
                user_type: $('input[name="user_type"]').val() || '',
                ajax: true
            },
            success: function(data) {
                $('#userTableBody').html(data);
                // Re-initialize Lucide icons หลังจากโหลดข้อมูลใหม่ (ใช้ setTimeout เพื่อให้ DOM render เสร็จก่อน)
                setTimeout(function() {
                    if (window.lucide && typeof window.lucide.replace === 'function') {
                        window.lucide.replace({ 'stroke-width': 1.5 });
                    }
                    // Re-init Flowbite components ถ้ามี
                    if (typeof initFlowbite === 'function') {
                        initFlowbite();
                    }
                }, 50);
            }
        });
    }

    function closePreview() {
        hidePreviewModal();
        // เปิด Import modal กลับมาเพื่อให้เลือกไฟล์ใหม่ได้
        showImportModal();
    }

    function cancelImportPreview() {
        // reset form แล้วเปิด import modal กลับ
        hidePreviewModal();
        resetImportForm();
        showImportModal();
    }
    
    /**
     * showPreviewModal: แสดง preview modal พร้อม backdrop
     */
    function showPreviewModal() {
        document.getElementById('importPreviewBackdrop').classList.remove('hidden');
        document.getElementById('importPreviewModal').classList.remove('hidden');
    }
    
    /**
     * hidePreviewModal: ซ่อน preview modal พร้อม backdrop
     */
    function hidePreviewModal() {
        document.getElementById('importPreviewModal').classList.add('hidden');
        document.getElementById('importPreviewBackdrop').classList.add('hidden');
    }

    /**
     * resetImportForm: reset form import โดยไม่เปิด modal
     */
    function resetImportForm() {
        // clear token and file
        document.getElementById('import-token').value = '';
        const input = document.getElementById('import-file-input');
        input.value = '';
        // reset UI
        const placeholder = document.getElementById('upload-placeholder');
        const fileSelected = document.getElementById('file-selected');
        const loadingIndicator = document.getElementById('importLoading');
        placeholder.classList.remove('hidden');
        fileSelected.classList.add('hidden');
        fileSelected.classList.remove('flex');
        loadingIndicator.classList.add('hidden');
        // reset confirm button
        const confirmBtn = document.getElementById('confirmImportBtn');
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = 'ยืนยันนำเข้า';
        }
        // ปิด preview modal
        hidePreviewModal();
    }

    function confirmImport() {
        const token = document.getElementById('import-token').value;
        const confirmBtn = document.getElementById('confirmImportBtn');
        
        if (!token) {
            return alert('ไม่มีไฟล์สำหรับนำเข้า');
        }

        // แสดง loading state
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<svg class="animate-spin h-4 w-4 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>กำลังนำเข้า...';

        const fd = new FormData();
        fd.append('_token', '{{ csrf_token() }}');
        fd.append('token', token);

        fetch("{{ route('users.import') }}", {
            method: 'POST',
            body: fd,
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(data => {
                    // เก็บ error_type เพื่อใช้แสดง modal ที่เหมาะสม
                    const error = new Error(data.error || 'เกิดข้อผิดพลาดขณะนำเข้า');
                    error.errorType = data.error_type || 'general';
                    error.duplicateUsers = data.duplicate_users || [];
                    error.duplicateInFile = data.duplicate_in_file || [];
                    throw error;
                });
            }
            return res.json();
        })
        .then(data => {
            // ปิด preview modal
            hidePreviewModal();
            // ลบ backdrop ทั้งหมด
            removeAllBackdrops();
            // reset form โดยไม่เปิด modal กลับ
            resetImportForm();
            // แสดง modal สำเร็จพร้อมข้อมูลสรุป
            showImportSuccessModal(data.message || 'นำเข้าข้อมูลเรียบร้อยแล้ว', data.imported_count || 0, data.total_count || 0);
            // reload table
            loadUsers();
        })
        .catch(err => {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = 'ยืนยันนำเข้า';
            // ปิด preview modal
            hidePreviewModal();
            // ลบ backdrop ทั้งหมด
            removeAllBackdrops();
            // แสดง error modal ที่สวยงาม
            showImportErrorModal(err.message, err.errorType, err.duplicateUsers, err.duplicateInFile);
        });
    }

    /**
     * showImportErrorModal: แสดง modal แจ้งเตือน error ที่สวยงาม
     */
    function showImportErrorModal(message, errorType, duplicateUsers, duplicateInFile) {
        const modal = document.getElementById('importErrorModal');
        const content = document.getElementById('importErrorContent');
        
        duplicateUsers = duplicateUsers || [];
        duplicateInFile = duplicateInFile || [];
        
        let contentHtml = '';
        
        if (errorType === 'duplicate') {
            // สร้างรายการ duplicate users
            let duplicateListHtml = '';
            
            if (duplicateUsers.length > 0) {
                duplicateListHtml += `
                    <div class="mb-3">
                        <p class="text-sm font-medium text-red-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            ซ้ำกับข้อมูลในระบบ (${duplicateUsers.length} รายการ):
                        </p>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-3 max-h-40 overflow-y-auto">
                            <ul class="space-y-1">
                                ${duplicateUsers.map(user => `
                                    <li class="flex items-center gap-2 text-red-700">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-medium">${user}</span>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>
                `;
            }
            
            if (duplicateInFile.length > 0) {
                duplicateListHtml += `
                    <div class="mb-3">
                        <p class="text-sm font-medium text-orange-700 mb-2">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                            </svg>
                            ซ้ำภายในไฟล์ Excel (${duplicateInFile.length} รายการ):
                        </p>
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 max-h-40 overflow-y-auto">
                            <ul class="space-y-1">
                                ${duplicateInFile.map(user => `
                                    <li class="flex items-center gap-2 text-orange-700">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-medium">${user}</span>
                                    </li>
                                `).join('')}
                            </ul>
                        </div>
                    </div>
                `;
            }
            
            const totalDuplicates = duplicateUsers.length + duplicateInFile.length;
            
            contentHtml = `
                <div class="mb-4">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">พบข้อมูลซ้ำ ${totalDuplicates} รายการ</h4>
                    <p class="text-gray-600 mb-4">ไม่สามารถนำเข้าข้อมูลได้เนื่องจากชื่อผู้ใช้ซ้ำ</p>
                    ${duplicateListHtml}
                    <p class="text-sm text-gray-500 mt-3">กรุณาตรวจสอบและแก้ไขไฟล์ Excel ของคุณ แล้วลองนำเข้าใหม่อีกครั้ง</p>
                </div>
            `;
        } else {
            contentHtml = `
                <div class="mb-4">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-red-100 rounded-full mb-3">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">เกิดข้อผิดพลาด</h4>
                    <p class="text-gray-600">${message || 'เกิดข้อผิดพลาดขณะนำเข้าข้อมูล กรุณาลองใหม่อีกครั้ง'}</p>
                </div>
            `;
        }
        
        content.innerHTML = contentHtml;
        document.getElementById('importErrorBackdrop').classList.remove('hidden');
        modal.classList.remove('hidden');
        // ให้แน่ใจว่า modal อยู่บนสุด
        modal.style.zIndex = '10001';
    }
    
    /**
     * closeImportErrorModal: ปิด error modal
     */
    function closeImportErrorModal() {
        console.log('closeImportErrorModal called');
        const modal = document.getElementById('importErrorModal');
        const backdrop = document.getElementById('importErrorBackdrop');
        
        if (modal) modal.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
        
        // ลบ backdrop และคืนสถานะหน้าจอ
        removeAllBackdrops();
        
        // reset form
        resetImportForm();
        
        console.log('closeImportErrorModal completed');
    }
    
    /**
     * closeImportErrorAndRetry: ปิด error modal และเปิด import modal เพื่อลองใหม่
     */
    function closeImportErrorAndRetry() {
        console.log('closeImportErrorAndRetry called');
        const modal = document.getElementById('importErrorModal');
        const backdrop = document.getElementById('importErrorBackdrop');
        
        if (modal) modal.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
        
        // ลบ backdrop และคืนสถานะหน้าจอ
        removeAllBackdrops();
        
        // reset form
        resetImportForm();
        
        // เปิด import modal
        setTimeout(() => {
            showImportModal();
        }, 100);
        
        console.log('closeImportErrorAndRetry completed');
    }

    /**
     * showImportSuccessModal: แสดง modal แจ้งเตือนสำเร็จพร้อมข้อมูลสรุป
     */
    function showImportSuccessModal(message, importedCount, totalCount) {
        const modal = document.getElementById('importSuccessModal');
        const content = document.getElementById('importSuccessContent');
        
        const contentHtml = `
            <div class="mb-4">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-full mb-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">นำเข้าข้อมูลสำเร็จ</h4>
                <p class="text-gray-600 mb-4">${message}</p>
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center justify-center gap-6">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-2xl font-bold text-green-700">${importedCount}</span>
                            </div>
                            <span class="text-sm text-green-600">รายการที่นำเข้า</span>
                        </div>
                        ${totalCount > 0 ? `
                        <div class="border-l border-green-300 h-12"></div>
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-1">
                                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-2xl font-bold text-gray-700">${totalCount}</span>
                            </div>
                            <span class="text-sm text-gray-600">รายการทั้งหมด</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
        
        content.innerHTML = contentHtml;
        document.getElementById('importSuccessBackdrop').classList.remove('hidden');
        modal.classList.remove('hidden');
        modal.style.zIndex = '10001';
    }
    
    /**
     * closeImportSuccessModal: ปิด success modal
     */
    function closeImportSuccessModal() {
        console.log('closeImportSuccessModal called');
        const modal = document.getElementById('importSuccessModal');
        const backdrop = document.getElementById('importSuccessBackdrop');
        
        if (modal) modal.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
        
        // ลบ backdrop และคืนสถานะหน้าจอ
        removeAllBackdrops();
        
        console.log('closeImportSuccessModal completed');
    }

    /**
     * showDeleteConfirmModal: แสดง modal ยืนยันการลบผู้ใช้
     */
    function showDeleteConfirmModal(userId, userName, deleteUrl) {
        const modal = document.getElementById('deleteConfirmModal');
        const backdrop = document.getElementById('deleteConfirmBackdrop');
        const userNameEl = document.getElementById('deleteUserName');
        const form = document.getElementById('deleteUserForm');
        
        // แสดงชื่อผู้ใช้
        userNameEl.textContent = userName;
        // ตั้งค่า action URL ของ form
        form.action = deleteUrl;
        
        // แสดง modal
        backdrop.classList.remove('hidden');
        modal.classList.remove('hidden');
    }

    /**
     * closeDeleteConfirmModal: ปิด modal ยืนยันการลบ
     */
    function closeDeleteConfirmModal() {
        const modal = document.getElementById('deleteConfirmModal');
        const backdrop = document.getElementById('deleteConfirmBackdrop');
        
        if (modal) modal.classList.add('hidden');
        if (backdrop) backdrop.classList.add('hidden');
    }
</script>

<script>
    /**
     * openEditModal:
     * - เติมค่าฟอร์มแก้ไขจาก object user ที่รับมา (จาก AJAX หรือ data-* attribute)
     * - ตั้ง action ของฟอร์มให้ชี้ไปยัง route update ของ user นั้นๆ
     */
    function openEditModal(user) {
        document.getElementById('edit_User_id').value = user.User_id;
        document.getElementById('edit_User_name').value = user.User_name;
        document.getElementById('edit_User_Email').value = user.User_Email;
        document.getElementById('edit_Role_id').value = user.Role_id;
        document.getElementById('edit_User_type').value = user.User_type;
        
        // Update form action URL (replace :id placeholder)
        let form = document.getElementById('editUserForm');
        form.action = "{{ route('users.update', ':id') }}".replace(':id', user.User_id);
    }

    /**
     * toggleUserStatus:
     * - ส่ง AJAX เพื่ออัพเดตสถานะผู้ใช้ที่ backend
     * - อัปเดตข้อความสถานะบนหน้า และแสดง alert สำเร็จ/ล้มเหลว
     */
    function toggleUserStatus(userId, isActive) {
        const status = isActive ? 1 : 0;
        
        $.ajax({
            url: "{{ route('users.toggleStatus', ':id') }}".replace(':id', userId),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                _method: "PATCH",
                User_status: status
            },
            success: function(response) {
                // Update status text in table row
                $(`.status-text-${userId}`).text(isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน');
                
                // Build success alert HTML and show via shared showAlert()
                const alertHtml = `
                    <div class="bg-green-50 border-l-4 border-green-500 rounded-lg shadow-lg p-4 flex items-start justify-between gap-3" role="alert" data-alert>
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-green-800">สำเร็จ!</p>
                                <p class="text-sm text-green-700">เปลี่ยนสถานะผู้ใช้เรียบร้อยแล้ว</p>
                            </div>
                        </div>
                        <button type="button" class="text-green-500 hover:text-green-700" data-alert-close aria-label="ปิดการแจ้งเตือน">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                `;
                showAlert(alertHtml);
            },
            error: function(xhr) {
                // Revert checkbox visual state on error
                const checkbox = $(`.status-toggle[data-user-id="${userId}"]`);
                checkbox.prop('checked', !isActive);
                
                // Error alert
                const alertHtml = `
                    <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-lg p-4 flex items-start justify-between gap-3" role="alert" data-alert>
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-red-800">เกิดข้อผิดพลาด!</p>
                                <p class="text-sm text-red-700">ไม่สามารถเปลี่ยนสถานะได้</p>
                            </div>
                        </div>
                        <button type="button" class="text-red-500 hover:text-red-700" data-alert-close aria-label="ปิดการแจ้งเตือน">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </div>
                `;
                showAlert(alertHtml);
            }
        });
    }

    // Initialize UI helpers on DOMContentLoaded
    document.addEventListener('DOMContentLoaded', function() {
        // Re-init any Flowbite components if available
        if (typeof initFlowbite !== 'undefined') {
            initFlowbite();
        }
        
        // Close handler for alerts (delegated)
        $(document).on('click', '[data-alert-close]', function() {
            $(this).closest('[data-alert]').remove();
        });
    });
</script>

@endsection