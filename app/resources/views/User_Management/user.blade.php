@extends('Layouts.MainLayout')

@section('content')

<div class="mx-4 sm:mx-6 md:mx-8 my-4 flex flex-col gap-4">

    <!-- Filter Section -->
    <div class="bg-white border-2 border-gray-800 rounded-lg shadow-lg p-2 sm:p-2">
        <div class="toolbar">
            <div class="search-container">
                <form action="{{ route('users') }}" method="GET" class="relative w-full" id="searchForm">
                    <div class="search-icon-wrapper">
                        <svg class="search-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="hidden" name="role_id" value="{{ request('role_id') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="user_type" value="{{ request('user_type') }}">
                    <input type="text" name="search" id="searchInput" value="{{ request('search') }}" class="search-input text-xs sm:text-sm" placeholder="ค้นหาชื่อหรืออีเมล" autocomplete="off">
                </form>
            </div>
            <div class="toolbar-actions grid grid-cols-2 sm:flex gap-2 w-full sm:w-auto">
                <div class="relative col-span-2 sm:col-span-1">
                    <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="btn-primary w-full sm:w-auto flex justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                        <span class="truncate mr-2">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
                        <svg class="w-3.5 h-3.5 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="roleDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 absolute mt-2">
                        <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                          <li>
                            <a href="{{ route('users', ['search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="block px-4 py-2 hover:bg-gray-100">ทั้งหมด</a>
                          </li>
                          @foreach($roles as $role)
                          <li>
                            <a href="{{ route('users', [
                                'role_id' => $role->Role_id,
                                'search' => request('search'),
                                'status' => request('status'),
                                'user_type' => request('user_type')
                            ]) }}" class="block px-4 py-2 hover:bg-gray-100">{{ $role->Role_name }}</a>
                          </li>
                          @endforeach
                        </ul>
                    </div>
                </div>

                <div class="relative col-span-2 sm:col-span-1">
                    <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="btn-primary w-full sm:w-auto flex justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                        <span class="truncate mr-2">
                            @if(request('status') == '1')
                                เปิดใช้งาน
                            @elseif(request('status') == '0')
                                ปิดใช้งาน
                            @else
                                ทุกสถานะ
                            @endif
                        </span>
                        <svg class="w-3.5 h-3.5 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div id="statusDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 absolute mt-2">
                        <ul class="py-2 text-sm text-gray-700">
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'user_type' => request('user_type')]) }}" class="block px-4 py-2 hover:bg-gray-100">ทุกสถานะ</a>
                            </li>
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '1', 'user_type' => request('user_type')]) }}" class="block px-4 py-2 hover:bg-gray-100">เปิดใช้งาน</a>
                            </li>
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '0', 'user_type' => request('user_type')]) }}" class="block px-4 py-2 hover:bg-gray-100">ปิดใช้งาน</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="relative col-span-2 sm:col-span-1">
                    <button id="userTypeDropdownButton" data-dropdown-toggle="userTypeDropdown" class="btn-primary w-full sm:w-auto flex justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                        <span class="truncate mr-2">
                            @if(request('user_type') == 'internal')
                                บุคคลภายใน
                            @elseif(request('user_type') == 'external')
                                บุคคลภายนอก
                            @else
                                บัญชีทั้งหมด
                            @endif
                        </span>
                        <svg class="w-3.5 h-3.5 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div id="userTypeDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44 absolute mt-2">
                        <ul class="py-2 text-sm text-gray-700">
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status')]) }}" class="block px-4 py-2 hover:bg-gray-100">บัญชีทั้งหมด</a>
                            </li>
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'internal']) }}" class="block px-4 py-2 hover:bg-gray-100">บุคคลภายใน</a>
                            </li>
                            <li>
                                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'external']) }}" class="block px-4 py-2 hover:bg-gray-100">บุคคลภายนอก</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <button data-modal-target="importUserModal" data-modal-toggle="importUserModal" class="btn-primary col-span-1 sm:col-span-1 flex justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose whitespace-nowrap" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                    <i data-lucide="upload" class="w-4 h-4 mr-1"></i>
                    Import
                </button>
                <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="btn-primary col-span-1 sm:col-span-1 flex justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose whitespace-nowrap" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                    + เพิ่มผู้ใช้ใหม่
                </button>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white border-2 border-gray-800 rounded-lg shadow-lg p-3 sm:p-4 flex-1 flex flex-col">
        <!-- Table -->
        <div class="overflow-x-auto overflow-y-auto flex-1" style="max-height: calc(100vh - 320px); min-height: 300px;">
            <table class="w-full text-sm text-left text-gray-700">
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
                <tbody id="userTableBody">
                    @include('User_Management.user_table')
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3" id="paginationContainer">
            <div class="text-xs sm:text-sm text-gray-600 order-2 sm:order-1">
                แสดง {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} จาก {{ $users->total() }} รายการ
            </div>
            @if ($users->hasPages())
            <nav class="flex items-center gap-1 sm:gap-2 order-1 sm:order-2 flex-wrap justify-center">
                {{-- Previous Page Link --}}
                @if ($users->onFirstPage())
                    <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ก่อนหน้า</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ก่อนหน้า</a>
                @endif

                {{-- Pagination Elements --}}
                @php
                    $start = max(1, $users->currentPage() - 1);
                    $end = min($users->lastPage(), $users->currentPage() + 1);
                @endphp
                
                @if($start > 1)
                    <a href="{{ $users->url(1) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">1</a>
                    @if($start > 2)
                        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                    @endif
                @endif

                @foreach (range($start, $end) as $page)
                    @if ($page == $users->currentPage())
                        <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-black bg-[#FFD700] border border-[#FFD700] rounded font-medium">{{ $page }}</span>
                    @else
                        <a href="{{ $users->url($page) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $page }}</a>
                    @endif
                @endforeach

                @if($end < $users->lastPage())
                    @if($end < $users->lastPage() - 1)
                        <span class="px-1 sm:px-2 py-1.5 text-xs sm:text-sm text-gray-500">...</span>
                    @endif
                    <a href="{{ $users->url($users->lastPage()) }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">{{ $users->lastPage() }}</a>
                @endif

                {{-- Next Page Link --}}
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">ถัดไป</a>
                @else
                    <span class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-400 bg-gray-100 rounded cursor-not-allowed">ถัดไป</span>
                @endif
            </nav>
            @endif
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        console.log('jQuery is loaded and ready');
        
        // Prevent form submit - use AJAX instead
        $('#searchForm').on('submit', function(e) {
            e.preventDefault();
            doSearch();
        });

        let timer;
        
        function doSearch() {
            let query = $('#searchInput').val();
            let $input = $('#searchInput');
            
            // Read the latest filter values at request time
            const role_id = $('input[name="role_id"]').val();
            const status = $('input[name="status"]').val();
            const user_type = $('input[name="user_type"]').val();

            console.log('Making AJAX request with:', { search: query, role_id, status, user_type, ajax: 1 });

            $.ajax({
                url: "{{ route('users') }}",
                type: "GET",
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                data: {
                    search: query,
                    role_id: role_id,
                    status: status,
                    user_type: user_type,
                    ajax: 1
                },
                beforeSend: function() {
                    $input.addClass('opacity-50');
                    console.log('Request sent...');
                },
                success: function(data) {
                    console.log('Response received, length:', data.length);
                    // Check if response is a redirect (contains login)
                    if (data.indexOf('login') > -1 || data.indexOf('Redirecting') > -1) {
                        console.log('Session expired, reloading page...');
                        location.reload();
                        return;
                    }
                    console.log('Response preview:', data.substring(0, 200));
                    $input.removeClass('opacity-50');
                    $('#userTableBody').html(data);
                    // Show pagination info but hide controls when searching
                    if (query.length > 0) {
                        $('#paginationContainer nav').hide();
                    } else {
                        $('#paginationContainer nav').show();
                    }
                },
                error: function(xhr, status, error) {
                    $input.removeClass('opacity-50');
                    console.error('Search error:', error);
                    console.log('Status:', status);
                    console.log('XHR Status:', xhr.status);
                    // If unauthorized, reload page
                    if (xhr.status === 401 || xhr.status === 419) {
                        location.reload();
                    }
                    console.log('Response:', xhr.responseText);
                }
            });
        }
        
        $('#searchInput').on('keyup', function(e) {
            // If Enter key, do search immediately
            if (e.keyCode === 13) {
                clearTimeout(timer);
                doSearch();
                return;
            }
            
            clearTimeout(timer);
            console.log('Search query:', $(this).val());
            
            timer = setTimeout(function() {
                doSearch();
            }, 300); // Delay 300ms to prevent too many requests
        });
    });
</script>

<!-- Create User Modal -->
<div id="createUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-10 sm:pt-16 md:pt-20 px-2 sm:px-4" style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-md sm:max-w-2xl md:max-w-3xl lg:max-w-4xl mx-auto">
        <div class="relative bg-white rounded-xl shadow-2xl max-h-[90vh] overflow-y-auto border border-gray-100">
            <!-- Header -->
            <div class="flex items-center justify-between p-5 border-b border-gray-200 bg-gradient-to-r from-[#FFD700] to-yellow-400 rounded-t-xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">เพิ่มผู้ใช้ใหม่</h3>
                </div>
                <button type="button" class="text-gray-700 bg-white/80 hover:bg-white rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors shadow-sm" data-modal-hide="createUserModal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <!-- Body -->
            <div class="p-6">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                        <!-- ชื่อผู้ใช้ -->
                        <div class="space-y-3">
                            <label for="User_name" class="block text-sm font-semibold text-gray-700">ชื่อผู้ใช้ <span class="text-red-500">*</span></label>
                            <input type="text" name="User_name" id="User_name" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-[#FFD700] focus:border-[#FFD700] p-3 transition-all hover:border-gray-400" placeholder="กรอกชื่อผู้ใช้" required>
                        </div>
                        <!-- อีเมล -->
                        <div class="space-y-3">
                            <label for="User_Email" class="block text-sm font-semibold text-gray-700">อีเมล <span class="text-red-500">*</span></label>
                            <input type="email" name="User_Email" id="User_Email" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-[#FFD700] focus:border-[#FFD700] p-3 transition-all hover:border-gray-400" placeholder="example@email.com" required>
                        </div>
                        <!-- รหัสผ่าน -->
                        <div class="space-y-3">
                            <label for="User_password" class="block text-sm font-semibold text-gray-700">รหัสผ่าน <span class="text-red-500">*</span></label>
                            <input type="password" name="User_password" id="User_password" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-[#FFD700] focus:border-[#FFD700] p-3 transition-all hover:border-gray-400" placeholder="••••••••" required>
                        </div>
                        <!-- สิทธิ์การใช้งาน -->
                        <div class="space-y-3">
                            <label for="Role_id" class="block text-sm font-semibold text-gray-700">สิทธิ์การใช้งาน <span class="text-red-500">*</span></label>
                            <select name="Role_id" id="Role_id" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-[#FFD700] focus:border-[#FFD700] p-3 transition-all hover:border-gray-400" required>
                                <option value="">-- เลือกสิทธิ์การใช้งาน --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- ประเภทบัญชี -->
                        <div class="space-y-3 md:col-span-2">
                            <label for="User_type" class="block text-sm font-semibold text-gray-700">ประเภทบัญชี <span class="text-red-500">*</span></label>
                            <div class="flex gap-8 pt-1">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="User_type" value="internal" class="w-4 h-4 text-[#FFD700] bg-gray-100 border-gray-300 focus:ring-[#FFD700] focus:ring-2" checked>
                                    <span class="text-sm text-gray-700 group-hover:text-gray-900">บุคคลภายใน</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="User_type" value="external" class="w-4 h-4 text-[#FFD700] bg-gray-100 border-gray-300 focus:ring-[#FFD700] focus:ring-2">
                                    <span class="text-sm text-gray-700 group-hover:text-gray-900">บุคคลภายนอก</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <!-- Footer Buttons -->
                    <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                        <button type="button" data-modal-hide="createUserModal" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-100 transition-all">
                            ยกเลิก
                        </button>
                        <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-gray-800 bg-[#FFD700] rounded-lg hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-10 sm:pt-16 md:pt-20 px-2 sm:px-4" style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-md sm:max-w-2xl md:max-w-3xl lg:max-w-4xl mx-auto">
        <div class="relative bg-white rounded-xl shadow-2xl max-h-[90vh] overflow-y-auto border border-gray-100">
            <!-- Header -->
            <div class="flex items-center justify-between p-5 border-b border-gray-200 bg-gradient-to-r from-blue-500 to-blue-600 rounded-t-xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">แก้ไขข้อมูลผู้ใช้</h3>
                </div>
                <button type="button" class="text-white bg-white/20 hover:bg-white/30 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors" data-modal-hide="editUserModal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <!-- Body -->
            <div class="p-6">
                <form id="editUserForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="User_id" id="edit_User_id">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                        <!-- ชื่อผู้ใช้ -->
                        <div class="space-y-3">
                            <label for="edit_User_name" class="block text-sm font-semibold text-gray-700">ชื่อผู้ใช้ <span class="text-red-500">*</span></label>
                            <input type="text" name="User_name" id="edit_User_name" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 p-3 transition-all hover:border-gray-400" required>
                        </div>
                        <!-- อีเมล -->
                        <div class="space-y-3">
                            <label for="edit_User_Email" class="block text-sm font-semibold text-gray-700">อีเมล <span class="text-red-500">*</span></label>
                            <input type="email" name="User_Email" id="edit_User_Email" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 p-3 transition-all hover:border-gray-400" required>
                        </div>
                        <!-- รหัสผ่านใหม่ -->
                        <div class="space-y-3">
                            <label for="edit_User_password" class="block text-sm font-semibold text-gray-700">รหัสผ่านใหม่ <span class="text-gray-400 text-xs font-normal">(ไม่บังคับ)</span></label>
                            <input type="password" name="User_password" id="edit_User_password" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 p-3 transition-all hover:border-gray-400" placeholder="เว้นว่างถ้าไม่ต้องการเปลี่ยน">
                        </div>
                        <!-- สิทธิ์การใช้งาน -->
                        <div class="space-y-3">
                            <label for="edit_Role_id" class="block text-sm font-semibold text-gray-700">สิทธิ์การใช้งาน <span class="text-red-500">*</span></label>
                            <select name="Role_id" id="edit_Role_id" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 p-3 transition-all hover:border-gray-400" required>
                                <option value="">-- เลือกสิทธิ์การใช้งาน --</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- ประเภทบัญชี -->
                        <div class="space-y-3 md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700">ประเภทบัญชี <span class="text-red-500">*</span></label>
                            <div class="flex gap-8 pt-1">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="User_type" id="edit_User_type_internal" value="internal" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                    <span class="text-sm text-gray-700 group-hover:text-gray-900">บุคคลภายใน</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="radio" name="User_type" id="edit_User_type_external" value="external" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-2">
                                    <span class="text-sm text-gray-700 group-hover:text-gray-900">บุคคลภายนอก</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <!-- Footer Buttons -->
                    <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                        <button type="button" data-modal-hide="editUserModal" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-4 focus:ring-gray-100 transition-all">
                            ยกเลิก
                        </button>
                        <button type="submit" class="px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            บันทึกการแก้ไข
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" data-modal-hide="editUserModal" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">ยกเลิก</button>
                        <button type="submit" class="text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center shadow-sm hover:shadow transition-all">บันทึกการแก้ไข</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import User Modal -->
<div id="importUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4" style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-xs sm:max-w-sm md:max-w-md mx-auto">
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="importUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-6 py-6 text-center">
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                </svg>
                <h3 class="mb-4 text-lg font-medium text-gray-900">นำเข้าข้อมูลผู้ใช้</h3>
                <p class="mb-5 text-sm text-gray-500">อัปโหลดไฟล์ Excel (.xlsx, .xls) หรือ CSV เพื่อนำเข้าข้อมูลผู้ใช้</p>
                
                <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="upload-placeholder">
                                <svg class="w-8 h-8 mb-2 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                </svg>
                                <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">คลิกเพื่อเลือกไฟล์</span></p>
                                <p class="text-xs text-gray-500">.xlsx, .xls, .csv (สูงสุด 10MB)</p>
                            </div>
                            <div class="hidden flex-col items-center justify-center pt-5 pb-6" id="file-selected">
                                <svg class="w-8 h-8 mb-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="mb-1 text-sm text-gray-700 font-semibold" id="file-name"></p>
                            </div>
                            <input id="import-file-input" name="file" type="file" class="hidden" accept=".xlsx,.xls,.csv" required onchange="handleFileSelect(this)">
                        </label>
                    </div>
                    
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('users.template') }}" class="py-2.5 px-5 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Template
                        </a>
                        <button type="submit" class="py-2.5 px-5 text-sm font-medium text-black bg-[#FFD700] rounded-lg hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-yellow-300">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            นำเข้าข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function handleFileSelect(input) {
        const placeholder = document.getElementById('upload-placeholder');
        const fileSelected = document.getElementById('file-selected');
        const fileName = document.getElementById('file-name');
        
        if (input.files && input.files[0]) {
            placeholder.classList.add('hidden');
            fileSelected.classList.remove('hidden');
            fileSelected.classList.add('flex');
            fileName.textContent = input.files[0].name;
        } else {
            placeholder.classList.remove('hidden');
            fileSelected.classList.add('hidden');
            fileSelected.classList.remove('flex');
        }
    }
</script>

<script>
    function openEditModal(user) {
        document.getElementById('edit_User_id').value = user.User_id;
        document.getElementById('edit_User_name').value = user.User_name;
        document.getElementById('edit_User_Email').value = user.User_Email;
        document.getElementById('edit_Role_id').value = user.Role_id;
        
        // Set User_type radio button
        if (user.User_type === 'internal') {
            document.getElementById('edit_User_type_internal').checked = true;
        } else {
            document.getElementById('edit_User_type_external').checked = true;
        }
        
        // Update form action URL
        let form = document.getElementById('editUserForm');
        form.action = "{{ route('users.update', ':id') }}".replace(':id', user.User_id);
    }

    // Toggle user status function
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
                // Update status text
                $(`.status-text-${userId}`).text(isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน');
                
                // Show success message using shared function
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
                // Revert the toggle on error
                const checkbox = $(`.status-toggle[data-user-id="${userId}"]`);
                checkbox.prop('checked', !isActive);
                
                // Show error message using shared function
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

    // Initialize Flowbite modals when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Re-initialize Flowbite components
        if (typeof initFlowbite !== 'undefined') {
            initFlowbite();
        }
        
        // Add click handler for alert close buttons
        $(document).on('click', '[data-alert-close]', function() {
            $(this).closest('[data-alert]').remove();
        });
    });
</script>

@endsection
