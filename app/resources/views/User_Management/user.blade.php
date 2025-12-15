@extends('Layouts.MainLayout')
@section('content')

<div class="p-6 -mt-10" >
    
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
            <span class="font-medium">สำเร็จ!</span> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
            <span class="font-medium">เกิดข้อผิดพลาด!</span>
            <ul class="mt-1.5 list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white border border-blue-500 rounded-lg shadow-lg p-4 min-h-[600px]">
        <!-- Toolbar -->
        <div class="flex justify-between items-center mb-4 bg-blue-900 p-2 rounded-t-lg">
            <div class="flex items-center gap-2 w-1/2">
                <form action="{{ route('users') }}" method="GET" class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500" placeholder="ค้นหาชื่อหรืออีเมล">
                </form>
            </div>
            <div class="flex items-center gap-2">
                <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-sm px-4 py-2 text-center inline-flex items-center" type="button">
                    {{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }} 
                    <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>
                <!-- Dropdown menu -->
                <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                    <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
                      <li>
                        <a href="{{ route('users', ['search' => request('search')]) }}" class="block px-4 py-2 hover:bg-gray-100">ทั้งหมด</a>
                      </li>
                      @foreach($roles as $role)
                      <li>
                        <a href="{{ route('users', ['role_id' => $role->Role_id, 'search' => request('search')]) }}" class="block px-4 py-2 hover:bg-gray-100">{{ $role->Role_name }}</a>
                      </li>
                      @endforeach
                    </ul>
                </div>

                <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="bg-[#FFD700] hover:bg-yellow-500 text-black font-medium rounded-lg text-sm px-4 py-2">
                    + เพิ่มผู้ใช้ใหม่
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg border border-blue-500">
            <table class="w-full text-sm text-left text-gray-700">
                <thead class="text-base text-black uppercase bg-[#FFD700]">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-center">ลำดับ</th>
                        <th scope="col" class="px-6 py-3">ชื่อผู้ใช้</th>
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
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let timer;
        $('input[name="search"]').on('keyup', function() {
            clearTimeout(timer);
            let query = $(this).val();
            let role_id = "{{ request('role_id') }}";
            
            timer = setTimeout(function() {
                $.ajax({
                    url: "{{ route('users') }}",
                    type: "GET",
                    data: {
                        search: query,
                        role_id: role_id
                    },
                    success: function(data) {
                        $('#userTableBody').html(data);
                    }
                });
            }, 300); // Delay 300ms to prevent too many requests
        });
    });
</script>

<!-- Create User Modal -->
<div id="createUserModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="createUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-6 py-6 lg:px-8">
                <h3 class="mb-4 text-xl font-medium text-gray-900">เพิ่มผู้ใช้ใหม่</h3>
                <form class="space-y-6" action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div>
                        <label for="User_name" class="block mb-2 text-sm font-medium text-gray-900">ชื่อผู้ใช้</label>
                        <input type="text" name="User_name" id="User_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="User_Email" class="block mb-2 text-sm font-medium text-gray-900">อีเมล</label>
                        <input type="email" name="User_Email" id="User_Email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="User_password" class="block mb-2 text-sm font-medium text-gray-900">รหัสผ่าน</label>
                        <input type="password" name="User_password" id="User_password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="Role_id" class="block mb-2 text-sm font-medium text-gray-900">สิทธิ์การใช้งาน</label>
                        <select name="Role_id" id="Role_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="">เลือกสิทธิ์</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="User_type" class="block mb-2 text-sm font-medium text-gray-900">ประเภทบัญชี</label>
                        <select name="User_type" id="User_type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="internal">บุคคลภายใน</option>
                            <option value="external">บุคคลภายนอก</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกข้อมูล</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="editUserModal">
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                </svg>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="px-6 py-6 lg:px-8">
                <h3 class="mb-4 text-xl font-medium text-gray-900">แก้ไขข้อมูลผู้ใช้</h3>
                <form id="editUserForm" class="space-y-6" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="User_id" id="edit_User_id">
                    <div>
                        <label for="edit_User_name" class="block mb-2 text-sm font-medium text-gray-900">ชื่อผู้ใช้</label>
                        <input type="text" name="User_name" id="edit_User_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="edit_User_Email" class="block mb-2 text-sm font-medium text-gray-900">อีเมล</label>
                        <input type="email" name="User_Email" id="edit_User_Email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                    </div>
                    <div>
                        <label for="edit_User_password" class="block mb-2 text-sm font-medium text-gray-900">รหัสผ่านใหม่ (เว้นว่างถ้าไม่ต้องการเปลี่ยน)</label>
                        <input type="password" name="User_password" id="edit_User_password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                    </div>
                    <div>
                        <label for="edit_Role_id" class="block mb-2 text-sm font-medium text-gray-900">สิทธิ์การใช้งาน</label>
                        <select name="Role_id" id="edit_Role_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="">เลือกสิทธิ์</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->Role_id }}">{{ $role->Role_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="edit_User_type" class="block mb-2 text-sm font-medium text-gray-900">ประเภทบัญชี</label>
                        <select name="User_type" id="edit_User_type" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="internal">บุคคลภายใน</option>
                            <option value="external">บุคคลภายนอก</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit_User_status" class="block mb-2 text-sm font-medium text-gray-900">สถานะ</label>
                        <select name="User_status" id="edit_User_status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                            <option value="1">ใช้งาน</option>
                            <option value="0">ไม่ใช้งาน</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full text-black bg-[#FFD700] hover:bg-yellow-500 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">บันทึกการแก้ไข</button>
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
</script>

@endsection
