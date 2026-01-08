{{-- Status Dropdown --}}
<div class="relative">
    <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        <span class="truncate mr-2">
            @if(request('status') == '1')
            เปิดใช้งาน
            @elseif(request('status') == '0')
            ปิดใช้งาน
            @else
            ทุกสถานะ
            @endif
        </span>
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>
    <div id="statusDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700">
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="list" class="w-4 h-4 mr-2 text-gray-500"></i>
                    ทุกสถานะ
                </a>
            </li>
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '1', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-2 text-green-500"></i>
                    เปิดใช้งาน
                </a>
            </li>
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '0', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="x-circle" class="w-4 h-4 mr-2 text-red-500"></i>
                    ปิดใช้งาน
                </a>
            </li>
        </ul>
    </div>
</div>
