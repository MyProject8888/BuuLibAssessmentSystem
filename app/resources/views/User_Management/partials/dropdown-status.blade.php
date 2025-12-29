{{-- Status Dropdown --}}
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
