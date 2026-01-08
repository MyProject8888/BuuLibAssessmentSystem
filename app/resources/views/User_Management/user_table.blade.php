@php
    $startIndex = method_exists($users, 'currentPage')
        ? ($users->currentPage() - 1) * $users->perPage()
        : 0;
@endphp
@forelse($users as $index => $user)
<tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100" data-user-row="{{ $user->User_id }}">
    <td class="px-3 sm:px-4 py-3 sm:py-4 text-center" data-label="เลือก">
        <input type="checkbox" class="user-checkbox w-4 h-4 text-yellow-600 bg-gray-100 border-gray-300 rounded focus:ring-yellow-500 cursor-pointer"
            data-user-id="{{ $user->User_id }}"
            data-user-name="{{ $user->User_name }}"
            onchange="updateBulkSelection()">
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-center text-sm sm:text-base font-semibold text-gray-800" data-label="ลำดับ">{{ $startIndex + $index + 1 }}</td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base font-semibold text-gray-900 text-center" data-label="ชื่อผู้ใช้">{{ $user->User_name }}</td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base text-gray-700 break-all" data-label="อีเมล">{{ $user->User_Email }}</td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base text-gray-700" data-label="สิทธิ">{{ $user->role->Role_name ?? '-' }}</td>
    @php
        $isActive = ($user->User_status === '1' || $user->User_status === 1 || strtolower((string) $user->User_status) === 'active');
        $isInternal = ($user->User_type === 'internal' || $user->User_type === 1 || $user->User_type === '1');
    @endphp
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-center" data-label="สถานะ">
        <div class="flex items-center justify-center gap-2">
            <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" class="sr-only peer status-toggle"
                      data-user-id="{{ $user->User_id }}"
                      {{ $isActive ? 'checked' : '' }}
                      onchange="confirmToggle(this, @json($user->User_id))">
                <div class="w-11 h-6 bg-red-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
            </label>
            <span class="text-sm sm:text-base font-medium status-text-{{ $user->User_id }}">
                {{ $isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
            </span>
        </div>
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-center text-sm sm:text-base text-gray-700" data-label="บัญชี">
        {{ $isInternal ? 'ภายใน' : 'ภายนอก' }}
    </td>
    <td class="px-3 sm:px-6 py-3 sm:py-4 text-center" data-label="จัดการ">
        <div class="flex justify-center sm:justify-center gap-3">
            <button
                data-modal-target="editUserModal"
                data-modal-toggle="editUserModal"
                onclick="openEditModal({!! htmlspecialchars(json_encode($user), ENT_QUOTES, 'UTF-8') !!})"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-100 text-blue-600 hover:bg-blue-200 hover:text-blue-800 transition-colors duration-200"
                title="แก้ไข">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 21">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7.418 17.861 1 20l2.139-6.418m4.279 4.279 10.7-10.7a3.027 3.027 0 0 0-2.14-5.165c-.802 0-1.571.319-2.139.886l-10.7 10.7m4.279 4.279-4.279-4.279m2.139 2.14 7.844-7.844m-1.426-2.853 4.279 4.279"/>
                </svg>
            </button>
            <button type="button"
                onclick="showDeleteConfirmModal('{{ $user->User_id }}', '{{ addslashes($user->User_name) }}', '{{ route('users.destroy', $user->User_id) }}')"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 hover:text-red-800 transition-colors duration-200"
                title="ลบ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                </svg>
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="px-6 py-8 text-center text-gray-500 text-base">
        ไม่มีข้อมูลผู้ใช้ในระบบ
    </td>
</tr>
@endforelse
