@php
    $startIndex = method_exists($users, 'currentPage') 
        ? ($users->currentPage() - 1) * $users->perPage() 
        : 0;
@endphp
@forelse($users as $index => $user)
<tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100">
    <td class="px-2 sm:px-6 py-2 sm:py-4 text-center font-medium" data-label="ลำดับ">{{ $startIndex + $index + 1 }}</td>
    <td class="px-2 sm:px-6 py-2 sm:py-4 font-medium text-gray-900 text-center" data-label="ชื่อผู้ใช้">{{ $user->User_name }}</td>
    <td class="px-2 sm:px-6 py-2 sm:py-4 text-xs sm:text-sm break-all" data-label="อีเมล">{{ $user->User_Email }}</td>
    <td class="px-2 sm:px-6 py-2 sm:py-4" data-label="สิทธิ">{{ $user->role->Role_name ?? '-' }}</td>
    @php
        $isActive = ($user->User_status === '1' || $user->User_status === 1 || strtolower((string) $user->User_status) === 'active');
        $isInternal = ($user->User_type === 'internal' || $user->User_type === 1 || $user->User_type === '1');
    @endphp
    <td class="px-2 sm:px-6 py-2 sm:py-4 text-center" data-label="สถานะ">
        <div class="flex items-center justify-center gap-2">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer status-toggle" 
                       data-user-id="{{ $user->User_id }}"
                       {{ $isActive ? 'checked' : '' }}
                       onchange="toggleUserStatus(@json($user->User_id), this.checked)">
                <div class="w-11 h-6 bg-red-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
            </label>
            <span class="text-xs sm:text-sm font-medium status-text-{{ $user->User_id }}">
                {{ $isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
            </span>
        </div>
    </td>
    <td class="px-2 sm:px-6 py-2 sm:py-4 text-center text-xs sm:text-sm" data-label="บัญชี">
        {{ $isInternal ? 'ภายใน' : 'ภายนอก' }}
    </td>
    <td class="px-2 sm:px-6 py-2 sm:py-4 text-center" data-label="จัดการ">
        <div class="flex justify-center sm:justify-center gap-2">
            <button 
                data-modal-target="editUserModal" 
                data-modal-toggle="editUserModal" 
                onclick="openEditModal({!! htmlspecialchars(json_encode($user), ENT_QUOTES, 'UTF-8') !!})"
                class="font-medium text-blue-600 hover:text-blue-900 p-1">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
            <form action="{{ route('users.destroy', $user->User_id) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบผู้ใช้นี้?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-medium text-red-600 hover:text-red-900 p-1">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
        ไม่มีข้อมูลผู้ใช้ในระบบ
    </td>
</tr>
@endforelse
