{{-- Filter Section: กล่องค้นหา + ปุ่มตัวกรอง (role, status, user type, import, add) --}}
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
                {{-- Role Dropdown --}}
                @include('User_Management.partials.dropdown-role')

                {{-- Status Dropdown --}}
                @include('User_Management.partials.dropdown-status')

                {{-- User Type Dropdown --}}
                @include('User_Management.partials.dropdown-user-type')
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
