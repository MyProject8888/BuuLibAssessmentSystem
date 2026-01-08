{{-- Role Dropdown --}}
<div class="relative">
    <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        <span class="truncate mr-2">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>
    <div id="roleDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    <i data-lucide="users" class="w-4 h-4 mr-2 text-gray-500"></i>
                    ทั้งหมด
                </a>
            </li>
            @foreach($roles as $role)
            <li>
                <a href="{{ route('users', ['role_id' => $role->Role_id, 'search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    @if($role->Role_name == 'Super Admin')
                    <i data-lucide="crown" class="w-4 h-4 mr-2 text-purple-500"></i>
                    @elseif($role->Role_name == 'Admin')
                    <i data-lucide="shield" class="w-4 h-4 mr-2 text-blue-500"></i>
                    @else
                    <i data-lucide="user" class="w-4 h-4 mr-2 text-green-500"></i>
                    @endif
                    {{ $role->Role_name }}
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</div>
