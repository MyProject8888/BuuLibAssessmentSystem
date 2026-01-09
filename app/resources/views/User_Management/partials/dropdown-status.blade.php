{{-- ====================================================================================== --}}
{{-- Status Dropdown: เมนูเลือกกรองตามสถานะผู้ใช้ (เปิดใช้งาน / ปิดใช้งาน / ทุกสถานะ)       --}}
{{-- ====================================================================================== --}}
<div class="relative">
    {{-- ปุ่มเปิด/ปิด dropdown: แสดงสถานะที่เลือก หรือ "ทุกสถานะ" ถ้าไม่มีการเลือก --}}
    <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
        {{-- แสดงข้อความตามค่า status ใน request --}}
        <span class="truncate mr-2">
            @if(request('status') == '1')
            {{-- status=1 หมายถึง เปิดใช้งาน --}}
            เปิดใช้งาน
            @elseif(request('status') == '0')
            {{-- status=0 หมายถึง ปิดใช้งาน --}}
            ปิดใช้งาน
            @else
            {{-- ไม่มีค่า status = แสดงทุกสถานะ --}}
            ทุกสถานะ
            @endif
        </span>
        {{-- ไอคอนลูกศรชี้ลง (Lucide) บอกว่าเป็น dropdown --}}
        <i data-lucide="chevron-down" class="w-4 h-4 inline-block"></i>
    </button>

    {{-- Dropdown Menu: รายการสถานะทั้งหมด (ซ่อนไว้จนกว่าจะคลิกปุ่ม) --}}
    <div id="statusDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-48 absolute mt-2">
        <ul class="py-2 text-sm text-gray-700">
            {{-- ตัวเลือก "ทุกสถานะ": ล้างค่า status แต่คงค่า filter อื่นไว้ --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอน list (Lucide) สำหรับ "ทุกสถานะ" --}}
                    <i data-lucide="list" class="w-4 h-4 mr-2 text-gray-500"></i>
                    ทุกสถานะ
                </a>
            </li>

            {{-- ตัวเลือก "เปิดใช้งาน": กรองเฉพาะ status=1 --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '1', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอนเครื่องหมายถูกในวงกลม (Lucide) สีเขียว --}}
                    <i data-lucide="check-circle" class="w-4 h-4 mr-2 text-green-500"></i>
                    เปิดใช้งาน
                </a>
            </li>

            {{-- ตัวเลือก "ปิดใช้งาน": กรองเฉพาะ status=0 --}}
            <li>
                <a href="{{ route('users', ['search' => request('search'), 'role_id' => request('role_id'), 'status' => '0', 'user_type' => request('user_type')]) }}" class="flex items-center px-4 py-2 hover:bg-gray-100">
                    {{-- ไอคอนเครื่องหมาย X ในวงกลม (Lucide) สีแดง --}}
                    <i data-lucide="x-circle" class="w-4 h-4 mr-2 text-red-500"></i>
                    ปิดใช้งาน
                </a>
            </li>
        </ul>
    </div>
</div>
