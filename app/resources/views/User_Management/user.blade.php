@extends('Layouts.MainLayout')
@section('content')

<div class="p-6 -mt-10" >
    
    @if(session('success'))
        <div class="alert-success flex items-start justify-between gap-3" role="alert" data-alert>
            <div><span class="alert-title">สำเร็จ!</span> {{ session('success') }}</div>
            <button type="button" class="text-base leading-none text-gray-500 hover:text-gray-800" data-alert-close aria-label="ปิดการแจ้งเตือน">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error flex items-start justify-between gap-3" role="alert" data-alert>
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

    <!-- Filter Section -->
    <div class="user-container mb-4 !min-h-0 !p-2 sm:!p-4">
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
                    <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-3 sm:px-4 py-2 text-center inline-flex items-center justify-between w-full" type="button">
                        <span class="truncate">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
                        <svg class="w-2.5 h-2.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <!-- Dropdown menu -->
                    <div id="roleDropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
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

                <div class="col-span-1">
                    <select id="statusFilter" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-2 sm:px-4 py-2 border-0 focus:ring-2 focus:ring-yellow-600 w-full" onchange="updateFilters()">
                        <option value="">ทุกสถานะ</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>เปิดใช้งาน</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>ปิดใช้งาน</option>
                    </select>
                </div>

                <div class="col-span-1">
                    <select id="userTypeFilter" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-xs sm:text-sm px-2 sm:px-4 py-2 border-0 focus:ring-2 focus:ring-yellow-600 w-full" onchange="updateFilters()">
                        <option value="">ประเภทบัญชี</option>
                        <option value="internal" {{ request('user_type') == 'internal' ? 'selected' : '' }}>บุคคลภายใน</option>
                        <option value="external" {{ request('user_type') == 'external' ? 'selected' : '' }}>บุคคลภายนอก</option>
                    </select>
                </div>

                <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="btn-primary col-span-2 justify-center text-xs sm:text-sm px-3 sm:px-4">
                    + เพิ่มผู้ใช้ใหม่
                </button>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="user-container">
        <!-- Table -->
        <div class="table-container max-h-[500px] overflow-y-auto">
            <table class="table">
                <thead class="table-header sticky top-0 z-10">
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
                const status = $('#statusFilter').val();
                const user_type = $('#userTypeFilter').val();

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

        // Update filters function
        window.updateFilters = function() {
            const searchValue = $('input[name="search"]').val();
            const roleValue = $('input[name="role_id"]').val();
            const statusValue = $('#statusFilter').val();
            const userTypeValue = $('#userTypeFilter').val();
            
            // Build URL with all parameters
            const params = new URLSearchParams();
            if (searchValue) params.append('search', searchValue);
            if (roleValue) params.append('role_id', roleValue);
            if (statusValue) params.append('status', statusValue);
            if (userTypeValue) params.append('user_type', userTypeValue);
            
            window.location.href = "{{ route('users') }}" + (params.toString() ? '?' + params.toString() : '');
        };
        
        // Keep hidden fields in sync
        $('#statusFilter, #userTypeFilter').on('change', function() {
            const searchForm = document.querySelector('.search-container form');
            if (searchForm) {
                const statusHidden = searchForm.querySelector('input[name="status"]');
                const typeHidden = searchForm.querySelector('input[name="user_type"]');
                if (statusHidden) statusHidden.value = $('#statusFilter').val();
                if (typeHidden) typeHidden.value = $('#userTypeFilter').val();
            }
        });
    });

    // Auto-dismiss alerts and allow manual close
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('[data-alert]');
        alerts.forEach(alert => {
            // auto close after 4s
            setTimeout(() => alert.remove(), 5000);

            const closeBtn = alert.querySelector('[data-alert-close]');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => alert.remove());
            }
        });
    });
</script>

<!-- Create User Modal -->
<div id="createUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-32 sm:pt-40 px-2 sm:px-4" style="z-index: 9999;">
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
<div id="editUserModal" tabindex="-1" aria-hidden="true" data-modal-backdrop="static" class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-32 sm:pt-40 px-2 sm:px-4" style="z-index: 9999;">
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
                        <div>
                            <label for="edit_User_type" class="form-label">ประเภทบัญชี</label>
                            <select name="User_type" id="edit_User_type" class="form-select" required>
                                <option value="internal">บุคคลภายใน</option>
                                <option value="external">บุคคลภายนอก</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_User_status" class="form-label">สถานะ</label>
                            <select name="User_status" id="edit_User_status" class="form-select" required>
                                <option value="1">ใช้งาน</option>
                                <option value="0">ไม่ใช้งาน</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกการแก้ไข</button>
                </form>
            </div>
        </div>
    </div>
</div>
                        </select>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center mt-4">บันทึกการแก้ไข</button>
                </form>
            </div>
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
        document.getElementById('edit_User_status').value = user.User_status;
        
        // Update form action URL
        let form = document.getElementById('editUserForm');
        form.action = "{{ route('users.update', ':id') }}".replace(':id', user.User_id);
    }

    // Initialize Flowbite modals when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Re-initialize Flowbite components
        if (typeof initFlowbite !== 'undefined') {
            initFlowbite();
        }
    });
</script>

@endsection
