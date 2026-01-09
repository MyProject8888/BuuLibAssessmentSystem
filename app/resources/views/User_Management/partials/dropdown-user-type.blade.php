{{-- ====================================================================================== --}}
{{-- User Type Dropdown: เมนูเลือกกรองตามประเภทบัญชี (บุคคลภายใน / บุคคลภายนอก / ทั้งหมด)  --}}
{{-- ====================================================================================== --}}
<div class="relative">
    {{-- ปุ่มเปิด/ปิด dropdown: แสดงประเภทบัญชีที่เลือก หรือ "บัญชีทั้งหมด" ถ้าไม่มีการเลือก --}}
    <button id="userTypeDropdownButton" data-dropdown-toggle="userTypeDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        {{-- แสดงข้อความตามค่า user_type ใน request --}}
        <span class="truncate mr-2">
            @if(request('user_type') == 'internal')
            {{-- user_type=internal หมายถึง บุคคลภายใน --}}
            บุคคลภายใน
            @elseif(request('user_type') == 'external')
            {{-- user_type=external หมายถึง บุคคลภายนอก --}}
            บุคคลภายนอก
            @else
            {{-- ไม่มีค่า user_type = แสดงบัญชีทั้งหมด --}}
            บัญชีทั้งหมด
            @endif
        </span>
        {{-- ไอคอนลูกศรชี้ลง (Lucide) บอกว่าเป็น dropdown --}}
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>

    {{-- Dropdown Menu: รายการประเภทบัญชีทั้งหมด (ซ่อนไว้จนกว่าจะคลิกปุ่ม) --}}
    <div id="userTypeDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700">
            {{-- ตัวเลือก "บัญชีทั้งหมด": ล้างค่า user_type แต่คงค่า filter อื่นไว้ --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอน users (Lucide) สำหรับ "บัญชีทั้งหมด" --}}
                    <i data-lucide="users" class="w-4 h-4 mr-2 text-gray-500"></i>
                    บัญชีทั้งหมด
                </a>
            </li>

            {{-- ตัวเลือก "บุคคลภายใน": กรองเฉพาะ user_type=internal --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'internal']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอนผู้ใช้พร้อมเครื่องหมายถูก (Lucide) สีน้ำเงิน --}}
                    <i data-lucide="user-check" class="w-4 h-4 mr-2 text-blue-500"></i>
                    บุคคลภายใน
                </a>
            </li>

            {{-- ตัวเลือก "บุคคลภายนอก": กรองเฉพาะ user_type=external --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => request('status'), 'user_type' => 'external']) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอนผู้ใช้พร้อมเครื่องหมาย X (Lucide) สีส้ม --}}
                    <i data-lucide="user-x" class="w-4 h-4 mr-2 text-orange-500"></i>
                    บุคคลภายนอก
                </a>
            </li>
        </ul>
    </div>
</div>
