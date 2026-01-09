{{-- ====================================================================================== --}}
{{-- Role Dropdown: เมนูเลือกกรองตามสิทธิ์ผู้ใช้ (Super Admin, Admin, User, ฯลฯ)            --}}
{{-- ====================================================================================== --}}
<div class="relative">
    {{-- ปุ่มเปิด/ปิด dropdown: แสดงชื่อ role ที่เลือก หรือ "ทั้งหมด" ถ้าไม่มีการเลือก --}}
    <button id="dropdownDefaultButton" data-dropdown-toggle="roleDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        {{-- แสดงชื่อ role ปัจจุบัน หรือ "ทั้งหมด" ถ้าไม่มีค่า role_id ใน request --}}
        <span class="truncate mr-2">{{ request('role_id') ? $roles->firstWhere('Role_id', request('role_id'))->Role_name : 'ทั้งหมด' }}</span>
        {{-- ไอคอนลูกศรชี้ลง (Lucide) บอกว่าเป็น dropdown --}}
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>

    {{-- Dropdown Menu: รายการ role ทั้งหมด (ซ่อนไว้จนกว่าจะคลิกปุ่ม) --}}
    <div id="roleDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700" aria-labelledby="dropdownDefaultButton">
            {{-- ตัวเลือก "ทั้งหมด": ล้างค่า role_id แต่คงค่า filter อื่นไว้ --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอน users (Lucide) สำหรับ "ทั้งหมด" --}}
                    <i data-lucide="users" class="w-4 h-4 mr-2 text-gray-500"></i>
                    ทั้งหมด
                </a>
            </li>

            {{-- วนลูปแสดง role แต่ละตัวจาก $roles collection --}}
            @foreach($roles as $role)
            <li>
                {{-- ลิงก์กรองตาม role_id พร้อมส่งค่า filter อื่นๆ ไปด้วย --}}
                <a href="{{ route('users', ['role_id' => $role->Role_id, 'search' => request('search'), 'status' => request('status'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- แสดงไอคอนต่างกันตามชื่อ role --}}
                    @if($role->Role_name == 'Super Admin')
                    {{-- ไอคอนมงกุฎสำหรับ Super Admin (สีม่วง) --}}
                    <i data-lucide="crown" class="w-4 h-4 mr-2 text-purple-500"></i>
                    @elseif($role->Role_name == 'Admin')
                    {{-- ไอคอนโล่สำหรับ Admin (สีน้ำเงิน) --}}
                    <i data-lucide="shield" class="w-4 h-4 mr-2 text-blue-500"></i>
                    @else
                    {{-- ไอคอนผู้ใช้ทั่วไปสำหรับ role อื่นๆ (สีเขียว) --}}
                    <i data-lucide="user" class="w-4 h-4 mr-2 text-green-500"></i>
                    @endif
                    {{-- แสดงชื่อ role --}}
                    {{ $role->Role_name }}
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</div>
