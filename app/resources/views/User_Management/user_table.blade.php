@forelse($users as $index => $user)
<tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100">
    <td class="px-6 py-4 text-center font-medium">{{ $index + 1 }}</td>
    <td class="px-6 py-4 font-medium text-gray-900">{{ $user->User_name }}</td>
    <td class="px-6 py-4">{{ $user->User_Email }}</td>
    <td class="px-6 py-4">{{ $user->role->Role_name ?? '-' }}</td>
    <td class="px-6 py-4 text-center">
        @if($user->User_status == '1') 
            <span class="text-sm font-medium text-green-600 bg-green-100 px-2 py-0.5 rounded">ใช้งาน</span>
        @else
            <span class="text-sm font-medium text-red-500 bg-red-100 px-2 py-0.5 rounded">ไม่ใช้งาน</span>
        @endif
    </td>
    <td class="px-6 py-4 text-center">
        {{ $user->User_type == 'internal' ? 'บุคคลภายใน' : 'บุคคลภายนอก' }}
    </td>
    <td class="px-6 py-4 text-center">
        <div class="flex justify-center gap-2">
            <button 
                data-modal-target="editUserModal" 
                data-modal-toggle="editUserModal" 
                onclick="openEditModal({{ json_encode($user) }})"
                class="font-medium text-gray-600 hover:text-gray-900">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm0 16a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm1-5.034V12a1 1 0 0 1-2 0v-1.418a1 1 0 0 1 1.038-.999 1.436 1.436 0 0 0 1.488-1.441 1.501 1.501 0 1 0-3-.116.986.986 0 0 1-1.037.961 1 1 0 0 1-.96-1.037A3.5 3.5 0 1 1 11 11.466Z"/>
                </svg>
            </button>
            <form action="{{ route('users.destroy', $user->User_id) }}" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบผู้ใช้นี้?');" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-medium text-red-600 hover:text-red-900">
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
