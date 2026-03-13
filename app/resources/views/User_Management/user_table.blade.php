{{-- ========================================================================================== --}}
{{-- ไฟล์: User_Management/user_table.blade.php                                               --}}
{{-- คำอธิบาย: Partial view สำหรับแสดงแถวข้อมูลผู้ใช้ในตาราง                                   --}}
{{--           ไฟล์นี้ถูกเรียกใช้ทั้งตอนโหลดหน้าครั้งแรก และตอนรีโหลดผ่าน AJAX                  --}}
{{--                                                                                          --}}
{{-- ข้อมูลที่ต้องส่งเข้ามา (Variables):                                                       --}}
{{--   - $users : Collection/Paginator ของ User model (ต้อง eager load relationship 'role')    --}}
{{--                                                                                          --}}
{{-- JS Functions ที่เกี่ยวข้อง (ต้องมีในหน้าหลัก):                                             --}}
{{--   - updateBulkSelection()   → อัปเดตจำนวนที่เลือกใน bulk action bar                      --}}
{{--   - confirmToggle(el, id)   → ยืนยันเปลี่ยนสถานะเปิด/ปิดผู้ใช้                            --}}
{{--   - openEditModal(user)     → เปิด modal แก้ไขข้อมูลผู้ใช้                                --}}
{{--   - showDeleteConfirmModal(id, name, url) → เปิด modal ยืนยันลบผู้ใช้                     --}}
{{--                                                                                          --}}
{{-- โครงสร้างคอลัมน์ของตาราง:                                                                 --}}
{{--   1. Checkbox (bulk select) — ซ่อนเริ่มต้น แสดงเมื่อเข้าโหมดเลือกหลายรายการ              --}}
{{--   2. ลำดับ                                                                               --}}
{{--   3. ชื่อผู้ใช้                                                                             --}}
{{--   4. อีเมล                                                                                --}}
{{--   5. สิทธิ์ (Role)                                                                        --}}
{{--   6. สถานะ (Toggle เปิด/ปิด)                                                              --}}
{{--   7. ประเภทบัญชี (ภายใน/ภายนอก)                                                          --}}
{{--   8. ปุ่มจัดการ (แก้ไข / ลบ)                                                              --}}
{{-- ========================================================================================== --}}


{{-- ================================ --}}
{{-- SECTION 1: คำนวณลำดับเริ่มต้น    --}}
{{-- ================================ --}}
{{-- คำนวณเลขลำดับเริ่มต้นตาม pagination เพื่อให้ลำดับต่อเนื่องข้ามหน้า --}}
{{-- เช่น หน้า 2 แสดงหน้าละ 10 → startIndex = 10 → แถวแรกของหน้า 2 = ลำดับที่ 11 --}}
@php
    $startIndex = method_exists($users, 'currentPage')
        ? ($users->currentPage() - 1) * $users->perPage()
        : 0;
@endphp


{{-- ================================ --}}
{{-- SECTION 2: วนลูปแสดงแถวผู้ใช้    --}}
{{-- ================================ --}}
{{-- ใช้ @forelse เพื่อรองรับกรณีไม่มีข้อมูล (แสดง @empty แทน) --}}
@forelse($users as $index => $user)

    {{-- ---- แถวข้อมูลผู้ใช้แต่ละคน ---- --}}
    {{-- data-user-row ใช้สำหรับ JS ค้นหา/อ้างอิงแถวของผู้ใช้คนนี้ --}}
    <tr class="bg-[#FFF8DC] border-b hover:bg-yellow-100" data-user-row="{{ $user->User_id }}">

        {{-- ---- คอลัมน์ 1: Checkbox (Bulk Select) ---- --}}
        {{-- ซ่อนด้วย class "hidden" เริ่มต้น → แสดงเมื่อเข้าโหมด bulk select --}}
        {{-- JS: updateBulkSelection() จะนับจำนวน checkbox ที่ถูกเลือก --}}
        <td class="bulk-select-cell px-3 sm:px-4 py-3 sm:py-4 text-center hidden" data-label="เลือก">
            <input type="checkbox"
                class="user-checkbox w-4 h-4 text-yellow-600 bg-gray-100 border-gray-300 rounded focus:ring-yellow-500 cursor-pointer"
                data-user-id="{{ $user->User_id }}"
                data-user-name="{{ $user->User_name }}"
                onchange="updateBulkSelection()">
        </td>

        {{-- ---- คอลัมน์ 2: ลำดับ ---- --}}
        {{-- ลำดับ = startIndex + index + 1 เพื่อให้เลขต่อเนื่องข้ามหน้า --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-center text-sm sm:text-base font-semibold text-gray-800" data-label="ลำดับ">
            {{ $startIndex + $index + 1 }}
        </td>

        {{-- ---- คอลัมน์ 3: ชื่อผู้ใช้ ---- --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base font-semibold text-gray-900 text-center" data-label="ชื่อผู้ใช้">
            {{ $user->User_name }}
        </td>

        {{-- ---- คอลัมน์ 4: อีเมล ---- --}}
        {{-- break-all: ตัดบรรทัดกลางคำได้ กรณีอีเมลยาวเกินความกว้างคอลัมน์ --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base text-gray-700 break-all" data-label="อีเมล">
            {{ $user->User_Email }}
        </td>

        {{-- ---- คอลัมน์ 5: สิทธิ์ (Role) ---- --}}
        {{-- ดึงจาก relationship $user->role->Role_name, แสดง '-' ถ้ายังไม่ได้กำหนด role --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-sm sm:text-base text-gray-700" data-label="สิทธิ">
            {{ $user->role->Role_name ?? '-' }}
        </td>

        {{-- ---- คำนวณค่า boolean สำหรับสถานะ & ประเภทบัญชี ---- --}}
        {{-- รองรับหลายรูปแบบ: '1', 1, 'active' สำหรับสถานะ --}}
        {{-- รองรับหลายรูปแบบ: 'internal', 1, '1' สำหรับประเภท --}}
        @php
            $isActive   = ($user->User_status === '1' || $user->User_status === 1 || strtolower((string) $user->User_status) === 'active');
            $isInternal = ($user->User_type === 'internal' || $user->User_type === 1 || $user->User_type === '1');
        @endphp

        {{-- ---- คอลัมน์ 6: สถานะ (Toggle Switch) ---- --}}
        {{-- Toggle switch เปิด/ปิดการใช้งานผู้ใช้ --}}
        {{-- เมื่อกดจะเรียก confirmToggle() เพื่อยืนยันก่อนเปลี่ยนสถานะ --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-center" data-label="สถานะ">
            <div class="flex items-center justify-center gap-2">

                {{-- Toggle switch: ใช้ Tailwind "peer" class เพื่อเปลี่ยนสี div ตาม checkbox state --}}
                <label class="relative inline-flex items-center cursor-pointer">
                    {{-- Hidden checkbox (sr-only): ตัวเก็บ state จริง ไม่แสดงบนหน้าจอ --}}
                    <input type="checkbox" class="sr-only peer status-toggle"
                        data-user-id="{{ $user->User_id }}"
                        {{ $isActive ? 'checked' : '' }}
                        onchange="confirmToggle(this, @json($user->User_id))">

                    {{-- Visual toggle: สีเขียว = เปิดใช้งาน, สีแดง = ปิดใช้งาน --}}
                    <div class="w-11 h-6 bg-red-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300
                        rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full
                        peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px]
                        after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                        after:transition-all peer-checked:bg-green-500">
                    </div>
                </label>

                {{-- ข้อความสถานะ: JS จะอัปเดตข้อความนี้เมื่อ toggle เปลี่ยน --}}
                {{-- ใช้ class "status-text-{User_id}" เพื่อให้ JS ค้นหาได้ --}}
                <span class="text-sm sm:text-base font-medium status-text-{{ $user->User_id }}">
                    {{ $isActive ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}
                </span>
            </div>
        </td>

        {{-- ---- คอลัมน์ 7: ประเภทบัญชี ---- --}}
        {{-- ภายใน (internal) = พนักงานในองค์กร, ภายนอก (external) = บุคคลภายนอก --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-center text-sm sm:text-base text-gray-700" data-label="บัญชี">
            {{ $isInternal ? 'ภายใน' : 'ภายนอก' }}
        </td>

        {{-- ---- คอลัมน์ 8: ปุ่มจัดการ (แก้ไข / ลบ) ---- --}}
        <td class="px-3 sm:px-6 py-3 sm:py-4 text-center" data-label="จัดการ">
            <div class="flex justify-center sm:justify-center gap-3">

                {{-- ปุ่มแก้ไข --}}
                {{-- onclick: ส่งข้อมูล user ทั้ง object เป็น JSON ไปยัง openEditModal() --}}
                {{-- htmlspecialchars + json_encode: ป้องกัน XSS จากข้อมูลผู้ใช้ --}}
                <button
                    data-modal-target="editUserModal"
                    data-modal-toggle="editUserModal"
                    onclick="openEditModal({!! htmlspecialchars(json_encode($user), ENT_QUOTES, 'UTF-8') !!})"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg
                        bg-blue-100 text-blue-600 hover:bg-blue-200 hover:text-blue-800
                        transition-colors duration-200"
                    title="แก้ไข">
                    <i data-lucide="edit" class="w-5 h-5" aria-hidden="true"></i>
                </button>

                {{-- ปุ่มลบ --}}
                {{-- onclick: ส่ง User_id, ชื่อผู้ใช้, URL สำหรับ DELETE ไปยัง modal ยืนยันลบ --}}
                {{-- addslashes: ป้องกันชื่อที่มี quote ทำ JS พัง --}}
                <button type="button"
                    onclick="showDeleteConfirmModal('{{ $user->User_id }}', '{{ addslashes($user->User_name) }}', '{{ route('users.destroy', $user->User_id) }}')"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg
                        bg-red-100 text-red-600 hover:bg-red-200 hover:text-red-800
                        transition-colors duration-200"
                    title="ลบ">
                    <i data-lucide="trash-2" class="w-5 h-5" aria-hidden="true"></i>
                </button>

            </div>
        </td>

    </tr>

@empty
    {{-- ================================ --}}
    {{-- SECTION 3: กรณีไม่มีข้อมูลผู้ใช้    --}}
    {{-- ================================ --}}
    {{-- แสดงเมื่อ $users เป็น collection ว่าง (เช่น ค้นหาแล้วไม่เจอ) --}}
    <tr>
        <td colspan="8" class="px-6 py-8 text-center text-gray-500 text-base">
            ไม่มีข้อมูลผู้ใช้ในระบบ
        </td>
    </tr>
@endforelse


{{-- ================================ --}}
{{-- SECTION 4: Lucide Icons Reload    --}}
{{-- ================================ --}}
{{-- เมื่อโหลด partial นี้ผ่าน AJAX ไอคอน Lucide จะยังไม่ render --}}
{{-- ต้องเรียก createIcons() ใหม่เพื่อแปลง <i data-lucide="..."> เป็น SVG --}}
<script>
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
</script>
