{{-- ตารางผู้ใช้ที่ถูกซ่อน --}}
<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr style="background-color: var(--color-primary);">
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">ชื่อ</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">อีเมล</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">บทบาท</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider">ประเภท</th>
                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-900 uppercase tracking-wider">จัดการ</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition-colors">
                {{-- ชื่อ --}}
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center overflow-hidden">
                            @if($user->User_Image)
                                <img src="{{ asset('storage/' . $user->User_Image) }}" alt="{{ $user->User_name }}" class="h-10 w-10 rounded-full object-cover">
                            @else
                                <span class="text-gray-600 font-semibold">{{ strtoupper(substr($user->User_name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">{{ $user->User_name }}</div>
                        </div>
                    </div>
                </td>

                {{-- อีเมล --}}
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ $user->User_Email }}</div>
                </td>

                {{-- บทบาท --}}
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                        {{ $user->role->Role_name ?? 'ไม่ระบุ' }}
                    </span>
                </td>

                {{-- ประเภท --}}
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs rounded-full {{ $user->User_type === 'internal' ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $user->User_type === 'internal' ? 'ภายใน' : 'ภายนอก' }}
                    </span>
                </td>

                {{-- ปุ่มจัดการ --}}
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    <button type="button"
                        onclick="restoreUser({{ $user->User_id }}, '{{ addslashes($user->User_name) }}')"
                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-sm rounded-lg transition-colors">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        กู้คืน
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                    <div class="flex flex-col items-center gap-2">
                        <i data-lucide="users" class="w-12 h-12 text-gray-300"></i>
                        <p class="text-lg font-medium">ไม่พบผู้ใช้ที่ถูกซ่อน</p>
                        <p class="text-sm">ผู้ใช้ที่ถูกซ่อนจะแสดงที่นี่</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($users->hasPages())
<div class="mt-4 flex justify-center">
    {{ $users->links() }}
</div>
@endif
