@extends('Layouts.MainLayout')
@section('content')

<div class="p-6 -mt-10" >
    
    <!-- Alert Container -->
    <div id="alertContainer">
        @if(session('success'))
            <div class="alert-success flex items-start justify-between gap-3 mb-4" role="alert" data-alert>
                <div><span class="alert-title">สำเร็จ!</span> {{ session('success') }}</div>
                <button type="button" class="text-base leading-none text-gray-500 hover:text-gray-800" data-alert-close aria-label="ปิดการแจ้งเตือน">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error flex items-start justify-between gap-3 mb-4" role="alert" data-alert>
                <div>
                    <span class="alert-title">เกิดข้อผิดพลาด!</span>
                    <ul class="alert-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="text-base leading-none text-gray-500 hover:text-gray-800" data-alert-close aria-label="ปิดการแจ้งเตือน">×</button>
            </div>
        @endif
    </div>

    <!-- Filter Section -->
    <div class="user-container mb-4">
        <div class="toolbar">
            <div class="search-container">
                <form action="{{ route('users') }}" method="GET" class="relative w-full">
                    <div class="search-icon-wrapper">
                        <svg class="search-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="hidden" name="role_id" value="{{ request('role_id') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="user_type" value="{{ request('user_type') }}">
                    <input type="text" name="search" value="{{ request('search') }}" class="search-input text-xs sm:text-sm" placeholder="ค้นหาชื่อหรืออีเมล">
                </form>
            </div>
            <div class="toolbar-actions grid grid-cols-2 sm:flex gap-2 w-full sm:w-auto">
                <div class="relative col-span-2 sm:col-span-1">
                    <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="btn-primary col-span-2 justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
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

                <div class="col-span-1 relative">
                    <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="btn-primary col-span-2 justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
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

                <div class="col-span-1 relative">
                    <button id="userTypeDropdownButton" data-dropdown-toggle="userTypeDropdown" class="btn-primary col-span-2 justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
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

                <button data-modal-target="importUserModal" data-modal-toggle="importUserModal" class="btn-primary justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                    <svg class="w-4 h-4 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 19">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15h.01M4 12.5a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Zm7 0a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0Zm-7 0h.01M15 8h.01M4 4h.01M10 4h.01M15 4h.01M4 8h.01"/>
                    </svg>
                    Import
                </button>
                <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="btn-primary col-span-2 justify-center items-center text-xs sm:text-sm px-3 sm:px-4 leading-loose" style="padding-top: 0.35rem; padding-bottom: 0.35rem;">
                    + เพิ่มผู้ใช้ใหม่
                </button>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="user-container">
        <!-- Table -->
        <div class="table-container" style="max-height: 440px; overflow-y: auto; overflow-x: auto;">
            <table class="table">
                <thead class="table-header" style="position: sticky; top: 0; z-index: 10;">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-center">ลำดับ</th>
                        <th scope="col" class="px-6 py-3 text-center">ชื่อผู้ใช้</th>
                        <th scope="col" class="px-6 py-3">อีเมล</th>
                        <th scope="col" class="px-6 py-3">สิทธิ</th>
                        <th scope="col" class="px-6 py-3 text-center">สถานะ</th>
                        <th scope="col" class="px-6 py-3 text-center">บัญชี</th>
                        <th scope="col" class="px-6 py-3 text-center">จัดการ</th>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let timer;
        $('input[name="search"]').on('keyup', function() {
            clearTimeout(timer);
            let query = $(this).val();
            
            timer = setTimeout(function() {
                // Read the latest filter values at request time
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
                        user_type: user_type
                    },
                    success: function(data) {
                        $('#userTableBody').html(data);
                        // Hide pagination when searching
                        if (query.length > 0) {
                            $('#paginationContainer').hide();
                        } else {
                            $('#paginationContainer').show();
                        }
                    }
                });
            }, 300); // Delay 300ms to prevent too many requests
        });
    });

    // Auto-dismiss alerts and allow manual close
    let alertTimeout;
    
    function showAlert(alertHtml) {
        const alertContainer = $('#alertContainer');
        
        // Clear any existing timeout
        if (alertTimeout) {
            clearTimeout(alertTimeout);
        }
        
        // Remove all existing alerts
        alertContainer.empty();
        
        // Add new alert
        alertContainer.html(alertHtml);
        
        // Add close button handler
        alertContainer.find('[data-alert-close]').on('click', function() {
            $(this).closest('[data-alert]').remove();
            if (alertTimeout) {
                clearTimeout(alertTimeout);
                alertTimeout = null;
            }
        });
        
        // Set new timeout
        alertTimeout = setTimeout(() => {
            alertContainer.empty();
            alertTimeout = null;
        }, 4000);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('[data-alert]');
        alerts.forEach(alert => {
            // auto close after 5s for server-side alerts
            setTimeout(() => alert.remove(), 5000);

            const closeBtn = alert.querySelector('[data-alert-close]');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => alert.remove());
            }
        });
    });
</script>

<!-- Create User Modal -->
<div id="createUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-32 sm:pt-40 px-2 sm:px-4" style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-3xl">
        <div class="relative bg-white rounded-lg shadow">
            <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="createUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-4 py-4 sm:px-6 sm:py-6 lg:px-8">
                <h3 class="mb-4 text-lg sm:text-xl font-medium text-gray-900">เพิ่มผู้ใช้ใหม่</h3>
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="User_name" class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" name="User_name" id="User_name" class="form-input" required>
                        </div>
                        <div>
                            <label for="User_Email" class="form-label">อีเมล</label>
                            <input type="email" name="User_Email" id="User_Email" class="form-input" required>
                        </div>
                        <div>
                            <label for="User_password" class="form-label">รหัสผ่าน</label>
                            <input type="password" name="User_password" id="User_password" class="form-input" required>
                        </div>
                        <div>
                            <label for="Role_id" class="form-label">สิทธิ์การใช้งาน</label>
                            <select name="Role_id" id="Role_id" class="form-select" required>
                                <option value="">เลือกสิทธิ์</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="User_type" class="form-label">ประเภทบัญชี</label>
                            <select name="User_type" id="User_type" class="form-select" required>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกข้อมูล</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-32 sm:pt-40 px-2 sm:px-4" style="z-index: 9999; background-color: rgba(17, 24, 39, 0.5) !important;">
    <div class="relative w-full max-w-3xl">
        <div class="relative bg-white rounded-lg shadow">
            <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="editUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-4 py-4 sm:px-6 sm:py-6 lg:px-8">
                <h3 class="mb-4 text-lg sm:text-xl font-medium text-gray-900">แก้ไขข้อมูลผู้ใช้</h3>
                <form id="editUserForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="User_id" id="edit_User_id">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="edit_User_name" class="form-label">ชื่อผู้ใช้</label>
                            <input type="text" name="User_name" id="edit_User_name" class="form-input" required>
                        </div>
                        <div>
                            <label for="edit_User_Email" class="form-label">อีเมล</label>
                            <input type="email" name="User_Email" id="edit_User_Email" class="form-input" required>
                        </div>
                        <div>
                            <label for="edit_User_password" class="form-label">รหัสผ่านใหม่ (เว้นว่างถ้าไม่ต้องการเปลี่ยน)</label>
                            <input type="password" name="User_password" id="edit_User_password" class="form-input">
                        </div>
                        <div>
                            <label for="edit_Role_id" class="form-label">สิทธิ์การใช้งาน</label>
                            <select name="Role_id" id="edit_Role_id" class="form-select" required>
                                <option value="">เลือกสิทธิ์</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="edit_User_type" class="form-label">ประเภทบัญชี</label>
                            <select name="User_type" id="edit_User_type" class="form-select" required>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกการแก้ไข</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import User Modal -->
<div id="importUserModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-md h-full md:h-auto">
        <!-- Modal content -->
        <div class="relative p-4 text-center bg-white rounded-lg shadow sm:p-5">
            <button type="button" class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-toggle="importUserModal">
                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                <span class="sr-only">Close modal</span>
            </button>
            <svg class="text-gray-400 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 2a1 1 0 0 0-1 1v4.586l-2.293-2.293a1 1 0 0 0-1.414 1.414l4 4a1 1 0 0 0 1.414 0l4-4a1 1 0 0 0-1.414-1.414L11 7.586V3a1 1 0 0 0-1-1H9Z"/>
                <path d="M15 12a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-3a1 1 0 0 0-2 0v3a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3v-3a1 1 0 0 0-1-1Z"/>
            </svg>
            <p class="mb-4 text-gray-500">อัปโหลดไฟล์ Excel เพื่อนำเข้าข้อมูลผู้ใช้</p>
            <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none" id="file_input" name="file" type="file" required accept=".xlsx, .xls, .csv">
                </div>
                <div class="flex justify-center items-center space-x-4">
                    <a href="{{ asset('templates/user_import_template.xlsx') }}" download class="py-2 px-3 text-sm font-medium text-gray-500 bg-white rounded-lg border border-gray-200 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 hover:text-gray-900 focus:z-10">
                        ดาวน์โหลด Template
                    </a>
                    <button type="submit" class="btn-submit" style="width: auto;">
                        ยืนยันการนำเข้า
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openEditModal(user) {
        document.getElementById('edit_User_id').value = user.User_id;
        document.getElementById('edit_User_name').value = user.User_name;
        document.getElementById('edit_User_Email').value = user.User_Email;
        document.getElementById('edit_Role_id').value = user.Role_id;
        document.getElementById('edit_User_type').value = user.User_type;
        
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
                    <div class="alert-success flex items-start justify-between gap-3 mb-4" role="alert" data-alert>
                        <div><span class="alert-title">สำเร็จ!</span> เปลี่ยนสถานะผู้ใช้เรียบร้อยแล้ว</div>
                        <button type="button" class="text-base leading-none text-gray-500 hover:text-gray-800" data-alert-close aria-label="ปิดการแจ้งเตือน">×</button>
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
                    <div class="alert-error flex items-start justify-between gap-3 mb-4" role="alert" data-alert>
                        <div><span class="alert-title">เกิดข้อผิดพลาด!</span> ไม่สามารถเปลี่ยนสถานะได้</div>
                        <button type="button" class="text-base leading-none text-gray-500 hover:text-gray-800" data-alert-close aria-label="ปิดการแจ้งเตือน">×</button>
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
