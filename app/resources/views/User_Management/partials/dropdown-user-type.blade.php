{{-- User Type Dropdown --}}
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
