{{-- User Type Dropdown --}}
<div class="relative">
    <button id="userTypeDropdownButton" data-dropdown-toggle="userTypeDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        <span class="truncate mr-2">
            @if(request('user_type') == 'internal')
            บุคคลภายใน
            @elseif(request('user_type') == 'external')
            บุคคลภายนอก
            @else
            บัญชีทั้งหมด
            @endif
        </span>
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>
    <div id="userTypeDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700">
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="users" class="w-4 h-4 mr-2 text-gray-500"></i>
                    บัญชีทั้งหมด
                </a>
            </li>
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'internal']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="user-check" class="w-4 h-4 mr-2 text-blue-500"></i>
                    บุคคลภายใน
                </a>
            </li>
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'external']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="user-x" class="w-4 h-4 mr-2 text-orange-500"></i>
                    บุคคลภายนอก
                </a>
            </li>
        </ul>
    </div>
</div>
