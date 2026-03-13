{{--
|--------------------------------------------------------------------------
| User Management - หน้าจัดการผู้ใช้งาน
|--------------------------------------------------------------------------
|
| หน้านี้เป็นหน้าหลักของระบบจัดการผู้ใช้งาน (User Management)
| ประกอบด้วยส่วนต่าง ๆ ดังนี้:
|
|   1. Filter Section   — ตัวกรอง/ค้นหาผู้ใช้งาน
|   2. Bulk Action Bar   — แถบปุ่มดำเนินการแบบกลุ่ม (เลือกหลายรายการ)
|   3. User Table        — ตารางแสดงรายชื่อผู้ใช้ พร้อม pagination
|   4. Modals            — Pop-up สำหรับ สร้าง / แก้ไข / นำเข้า / ลบ ผู้ใช้
|   5. JavaScript Config — กำหนด route URLs + CSRF token ให้ JS ฝั่ง client
|   6. Loading & Icons   — แสดง loading animation และ init Lucide icons
|
| ไฟล์ JS หลัก: public/js/user-management.js
| CSS ตัวแปรสี: public/css/root.css
|
--}}

@extends('Layouts.MainLayout')

@section('content')

{{-- =====================================================================
     SECTION 1: Loading Animation
     แสดง spinner/loading overlay ขณะหน้ากำลังโหลด
     ===================================================================== --}}
@include('Loading')

{{-- =====================================================================
     SECTION 2: Stylesheet — โหลดตัวแปรสีกลาง (root.css)
     ===================================================================== --}}
<link rel="stylesheet" href="{{ asset('css/root.css') }}">

{{-- =====================================================================
     SECTION 3: Page-specific Styles
     Override Tailwind classes ให้ใช้ตัวแปรสีจาก root.css
     เพื่อให้เปลี่ยนธีมสีได้จากจุดเดียว
     ===================================================================== --}}
<style>
    /* --- Primary Color Overrides ---
       แทนที่ค่า hex ของ Tailwind ด้วยตัวแปร --color-primary จาก root.css */
    .bg-\[\#FFD700\],
    .bg-\[\#ffd700\] {
        background-color: var(--color-primary) !important;
        color: #000 !important;
    }

    /* --- Import Preview Table Header ---
       หัวตาราง preview ตอน import ไฟล์ Excel */
    #importPreviewHead th {
        background-color: var(--color-primary) !important;
        color: #000 !important;
    }

    /* --- Status Colors ---
       สีแสดงสถานะ สำเร็จ (success) / ผิดพลาด (danger) */
    .text-green-600 { color: var(--color-success) !important; }
    .bg-green-50    { background-color: rgba(34, 197, 94, 0.06) !important; }
    .text-red-600   { color: var(--color-danger) !important; }

    /* --- Modal Backdrop ---
       พื้นหลังโปร่งแสงของ Modal ทุกตัว */
    #importUserBackdrop,
    #importErrorBackdrop,
    #importPreviewBackdrop,
    #importSuccessBackdrop {
        background-color: rgba(0, 0, 0, 0.5);
    }

    /* --- Primary Button ---
       ปุ่มหลักที่ใช้ทั่วหน้า */
    .btn-primary {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
    }
</style>


{{-- =====================================================================
     SECTION 4: Page Content
     ===================================================================== --}}
<div class="mx-4 sm:mx-6 md:mx-8 my-1 flex flex-col gap-1 p-1">

    {{-- ---------------------------------------------------------------
         4.1 Filter Section — ตัวกรอง/ค้นหาผู้ใช้งาน
         (ดูรายละเอียดใน partials/filter-section.blade.php)
         --------------------------------------------------------------- --}}
    @include('User_Management.partials.filter-section')

    {{-- ---------------------------------------------------------------
         4.2 Bulk Action Bar — แถบปุ่มดำเนินการแบบกลุ่ม
         จะแสดงเมื่อผู้ใช้เลือก checkbox ในตาราง (ซ่อนไว้ด้วย class "hidden")
         - ปุ่ม "ล้างการเลือก"  → clearAllSelection()
         - ปุ่ม "ยกเลิก"        → resetBulkSelectMode()
         - ปุ่ม "ลบที่เลือก"    → showBulkDeleteModal()
         --------------------------------------------------------------- --}}
    <div id="bulkActionBar"
         class="hidden mx-0 sm:mx-0 px-4 py-3 bg-[#FFF8DC] border border-yellow-400
                rounded-lg shadow-sm flex items-center justify-between">

        {{-- ด้านซ้าย: แสดงจำนวนที่เลือก + ปุ่มล้าง --}}
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-yellow-600"></i>
                <span class="text-gray-700 font-medium">
                    เลือกแล้ว
                    <span id="selectedCount" class="text-yellow-700 font-bold">0</span>
                    รายการ
                </span>
            </div>
            <button type="button" onclick="clearAllSelection()"
                    class="text-sm text-gray-500 hover:text-gray-700 underline">
                ล้างการเลือก
            </button>
        </div>

        {{-- ด้านขวา: ปุ่มยกเลิก + ปุ่มลบ --}}
        <div class="flex items-center gap-2">
            <button type="button" onclick="resetBulkSelectMode()"
                    class="inline-flex items-center gap-2 px-4 py-2
                           bg-gray-500 hover:bg-gray-600 text-white
                           rounded-lg font-medium transition-colors shadow-sm">
                <i data-lucide="x" class="w-5 h-5"></i>
                ยกเลิก
            </button>
            <button type="button" onclick="showBulkDeleteModal()"
                    class="inline-flex items-center gap-2 px-4 py-2
                           bg-red-600 hover:bg-red-700 text-white
                           rounded-lg font-medium transition-colors shadow-sm">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
                ลบที่เลือก
            </button>
        </div>
    </div>

    {{-- ---------------------------------------------------------------
         4.3 User Table — ตารางแสดงรายชื่อผู้ใช้ + Pagination
         โหลดผ่าน AJAX เพื่อเปลี่ยนหน้าโดยไม่ต้อง reload
         (ดูรายละเอียดใน partials/table-with-pagination.blade.php)
         --------------------------------------------------------------- --}}
    <div class="p-3 sm:p-4 flex-1 flex flex-col">
        <div id="userTableSection">
            @include('User_Management.partials.table-with-pagination')
        </div>
    </div>

</div>


{{-- =====================================================================
     SECTION 5: Modals — Pop-up ต่าง ๆ
     แต่ละ Modal แยกเป็น partial เพื่อให้ไฟล์กระชับ
     ===================================================================== --}}

{{-- Modal: สร้างผู้ใช้ใหม่ --}}
@include('User_Management.partials.modal-create-user')

{{-- Modal: แก้ไขผู้ใช้ --}}
@include('User_Management.partials.modal-edit-user')

{{-- Modal: นำเข้าผู้ใช้จากไฟล์ Excel --}}
@include('User_Management.partials.modal-import')

{{-- Modal: ยืนยันการลบผู้ใช้ --}}
@include('User_Management.partials.modal-delete')


{{-- =====================================================================
     SECTION 6: JavaScript Configuration
     ส่งค่า CSRF token และ route URLs จาก Laravel ไปให้ JS ฝั่ง client
     JS จะใช้ค่าเหล่านี้ในการเรียก API (AJAX)
     หมายเหตุ: ':id' จะถูกแทนที่ด้วย ID จริงตอนเรียกใช้ใน JS
     ===================================================================== --}}
<script>
    window.csrfToken = "{{ csrf_token() }}";

    window.userRoutes = {
        index:             "{{ route('users') }}",                          // GET    — โหลดรายการผู้ใช้ (+ filter/pagination)
        toggleStatus:      "{{ route('users.toggleStatus', ':id') }}",      // PATCH  — เปิด/ปิดสถานะผู้ใช้
        update:            "{{ route('users.update', ':id') }}",            // PUT    — อัปเดตข้อมูลผู้ใช้
        destroy:           "{{ route('users.destroy', ':id') }}",           // DELETE — ลบผู้ใช้รายเดียว
        import:            "{{ route('users.import') }}",                   // POST   — นำเข้าผู้ใช้จาก Excel
        importPreview:     "{{ route('users.import.preview') }}",           // POST   — ดูตัวอย่างข้อมูลก่อน import
        bulkDestroy:       "{{ route('users.bulkDestroy') }}",              // POST   — ลบผู้ใช้หลายรายการ
        checkBeforeDelete: "{{ route('users.checkBeforeDelete', ':id') }}", // GET    — ตรวจสอบก่อนลบ (มีข้อมูลผูกอยู่?)
        restore:           "{{ route('users.restore', ':id') }}",           // POST   — กู้คืนผู้ใช้ที่ถูก soft-delete
    };
</script>


{{-- =====================================================================
     SECTION 7: Load External JS
     ไฟล์ user-management.js รวมฟังก์ชันทั้งหมดของหน้านี้
     (?v=timestamp ป้องกัน browser cache ไฟล์เก่า)
     ===================================================================== --}}
<script src="{{ asset('js/user-management.js') }}?v={{ time() }}"></script>


{{-- =====================================================================
     SECTION 8: Loading & Lucide Icons Initialization
     - แสดง loading overlay ทันทีที่เปิดหน้า
     - ซ่อน loading เมื่อ DOM พร้อม (DOMContentLoaded) และเมื่อโหลดครบ (load)
     - สร้าง helper function สำหรับ re-init icon หลังโหลด content แบบ dynamic
     ===================================================================== --}}
<script>
    // แสดง loading ทันที (ก่อน DOM โหลดเสร็จ)
    showLoading();

    // เมื่อ DOM โหลดเสร็จ → ซ่อน loading + สร้าง Lucide icons
    document.addEventListener('DOMContentLoaded', function () {
        hideLoading();

        if (typeof window.recreateLucide === 'function') {
            window.recreateLucide();
        }
    });

    // Safety net: ซ่อน loading อีกครั้งเมื่อทุกอย่างโหลดครบ (รูปภาพ, iframe ฯลฯ)
    window.addEventListener('load', function () {
        hideLoading();
    });

    // Helper: เรียกหลังโหลด content แบบ dynamic (เช่น เปลี่ยนหน้า pagination, เปิด modal)
    // เพื่อให้ Lucide icons ที่เพิ่มมาใหม่แสดงผลได้
    if (typeof window.reinitializeLucideIcons === 'undefined') {
        window.reinitializeLucideIcons = function () {
            if (typeof window.recreateLucide === 'function') {
                window.recreateLucide();
            }
        };
    }
</script>

@endsection
