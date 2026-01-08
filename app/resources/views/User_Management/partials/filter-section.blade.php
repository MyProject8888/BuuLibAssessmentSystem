{{-- Filter Section: กล่องค้นหา + ปุ่มตัวกรอง (role, status, user type, import, add) --}}
{{-- บรรทัดนี้เป็นหัวข้อของส่วน และจะไม่ถูกเรนเดอร์ใน HTML เพราะเป็น Blade comment --}}
<div class="p-4">
    {{-- Wrapper หลักของแถบค้นหา + ปุ่ม: มี padding รอบด้าน --}}
    <div class="rounded-lg shadow-md p-4 flex flex-col md:flex-row items-center gap-4"
        style="background-color: var(--color-third); border-radius: 0.5rem;">
        {{-- กล่องฟอร์มค้นหา: ส่งเป็น GET ไปยัง route('users') --}}
        <form action="{{ route('users') }}" method="GET" class="w-full md:w-2/3">
            {{-- ใช้ container แบบ relative เพื่อวางไอคอนค้นหาแบบ absolute ด้านใน --}}
            <div class="relative">
                {{-- ไอคอนค้นหา (Lucide) ถูกวางแบบ absolute บน input กล่องค้นหา --}}
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" aria-hidden="true"></i>
                {{-- ช่อง input สำหรับค้นหา ชื่อหรืออีเมล ค่าเริ่มต้นมาจาก request('search') --}}
                <input type="text" name="search" value="{{ request('search') }}" class="w-full h-12 pl-11 pr-4 rounded-full text-sm bg-white placeholder-gray-400 focus:outline-none" placeholder="ค้นหาชื่อหรืออีเมล">

                {{-- ฟิลด์ซ่อนสำหรับเก็บค่าตัวกรองอื่น ๆ (role, status, user_type) เพื่อให้ค่าส่งคงอยู่เมื่อค้นหา --}}
                <input type="hidden" name="role_id" value="{{ request('role_id') }}">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="hidden" name="user_type" value="{{ request('user_type') }}">
            </div>
        </form>

        {{-- ฝั่งปุ่มตัวกรองและการกระทำ: จัดวางด้วย flex และจัดชิดขวา --}}
        <div class="flex items-center gap-2 w-full md:w-1/3 justify-end">
            {{-- กลุ่ม dropdown (ซ่อนบนจอเล็ก) ประกอบด้วย role, status, user type --}}
            <div class="hidden sm:flex items-center gap-2">
                {{-- Role Dropdown: include partial ที่รับผิดชอบเมนูเลือก role --}}
                @include('User_Management.partials.dropdown-role')

                {{-- Status Dropdown: include partial ที่รับผิดชอบเมนูเลือกสถานะ --}}
                @include('User_Management.partials.dropdown-status')

                {{-- User Type Dropdown: include partial ที่รับผิดชอบเมนูเลือกประเภทบัญชี --}}
                @include('User_Management.partials.dropdown-user-type')
            </div>

            {{-- ปุ่ม Import: เรียกฟังก์ชัน JS showImportModal() เมื่อคลิก --}}
            <button onclick="showImportModal()" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
                {{-- ไอคอน import (Lucide) --}}
                <i data-lucide="import" class="w-4 h-4 mr-1"></i>
                {{-- ป้ายปุ่มภาษาอังกฤษ (ไม่ต้องเปลี่ยนค่า input) --}}
                Import
            </button>
            {{-- ปุ่มเพิ่มผู้ใช้: ใช้ data-modal attributes เพื่อเปิด modal createUserModal --}}
            <button data-modal-target="createUserModal" data-modal-toggle="createUserModal" class="btn-primary text-xs px-3 py-2.5 rounded flex items-center leading-normal" style="line-height: 1.75;">
                {{-- ไอคอน plus (Lucide) --}}
                <i data-lucide="plus" class="w-4 h-4 mr-1"></i>
                {{-- ป้ายปุ่มภาษาไทย --}}
                เพิ่มผู้ใช้ใหม่
            </button>
        </div>
    </div>
</div>
