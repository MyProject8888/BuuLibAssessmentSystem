{{-- ====================================================================================== --}}
{{-- Delete Confirm Modal: ยืนยันการลบผู้ใช้รายเดียว                                       --}}
{{-- ====================================================================================== --}}

{{-- Backdrop: พื้นหลังสีดำโปร่งแสง คลิกเพื่อปิด modal --}}
<div id="deleteConfirmBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeDeleteConfirmModal()"></div>

{{-- Delete Confirm Modal --}}
<div id="deleteConfirmModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    {{-- Modal Card: กล่องขาวตรงกลาง --}}
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        {{-- Header: พื้นหลังไล่สีแดง พร้อมไอคอนถังขยะ --}}
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            {{-- ไอคอนถังขยะในวงกลมขาว --}}
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                </svg>
            </div>
            {{-- หัวข้อ --}}
            <h3 class="text-white text-xl font-bold">ยืนยันการลบผู้ใช้</h3>
        </div>

        {{-- Content: เนื้อหาคำถามยืนยัน --}}
        <div class="px-6 py-6">
            <div class="text-center">
                <p class="text-gray-600 mb-4">คุณต้องการลบผู้ใช้นี้หรือไม่?</p>
                {{-- กล่องแสดงชื่อผู้ใช้ที่จะลบ --}}
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-center gap-2">
                        {{-- ไอคอนผู้ใช้ --}}
                        <svg class="w-5 h-5 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 14 18">
                            <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                        </svg>
                        {{-- ชื่อผู้ใช้ (จะถูกเติมค่าจาก JS) --}}
                        <span id="deleteUserName" class="font-semibold text-red-700"></span>
                    </div>
                </div>
                {{-- คำเตือน --}}
                <p class="text-sm text-gray-500">การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
            </div>
        </div>

        {{-- Footer: ปุ่มยกเลิกและยืนยันลบ --}}
        <div class="px-6 pb-6 flex justify-center gap-3">
            {{-- ปุ่มยกเลิก --}}
            <button type="button" onclick="closeDeleteConfirmModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ยกเลิก
            </button>
            {{-- ฟอร์มลบ: action จะถูกกำหนดจาก JS --}}
            <form id="deleteUserForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                    ยืนยันลบ
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ====================================================================================== --}}
{{-- Bulk Delete Confirm Modal: ยืนยันการลบผู้ใช้หลายรายการพร้อมกัน                        --}}
{{-- ====================================================================================== --}}

{{-- Backdrop: พื้นหลังสีดำโปร่งแสง คลิกเพื่อปิด modal --}}
<div id="bulkDeleteBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeBulkDeleteModal()"></div>

{{-- Bulk Delete Confirm Modal --}}
<div id="bulkDeleteModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    {{-- Modal Card: กล่องขาวตรงกลาง --}}
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        {{-- Header: พื้นหลังไล่สีแดง พร้อมไอคอนถังขยะ --}}
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            {{-- ไอคอนถังขยะในวงกลมขาว --}}
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                </svg>
            </div>
            {{-- หัวข้อ --}}
            <h3 class="text-white text-xl font-bold">ยืนยันการลบผู้ใช้หลายรายการ</h3>
        </div>

        {{-- Content: เนื้อหาคำถามยืนยัน --}}
        <div class="px-6 py-6">
            <div class="text-center">
                <p class="text-gray-600 mb-4">คุณต้องการลบผู้ใช้ที่เลือกหรือไม่?</p>
                {{-- กล่องแสดงจำนวนและรายชื่อผู้ใช้ที่จะลบ --}}
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-center gap-2 mb-3">
                        {{-- ไอคอนรายการ --}}
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                        </svg>
                        {{-- จำนวนรายการที่เลือก (จะถูกเติมค่าจาก JS) --}}
                        <span class="font-semibold text-red-700">จำนวน <span id="bulkDeleteCount">0</span> รายการ</span>
                    </div>
                    {{-- รายชื่อผู้ใช้ที่จะลบ (scroll ได้ถ้ามีหลายคน) --}}
                    <div id="bulkDeleteUserList" class="max-h-32 overflow-y-auto text-sm text-gray-600 text-left">
                        <!-- List of users to delete will be inserted here by JS -->
                    </div>
                </div>
                {{-- คำเตือน --}}
                <p class="text-sm text-gray-500">การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
            </div>
        </div>

        {{-- Footer: ปุ่มยกเลิกและยืนยันลบทั้งหมด --}}
        <div class="px-6 pb-6 flex justify-center gap-3">
            {{-- ปุ่มยกเลิก --}}
            <button type="button" onclick="closeBulkDeleteModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ยกเลิก
            </button>
            {{-- ปุ่มยืนยันลบทั้งหมด (เรียก JS function) --}}
            <button type="button" onclick="confirmBulkDelete()" id="confirmBulkDeleteBtn"
                class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                ยืนยันลบทั้งหมด
            </button>
        </div>
    </div>
</div>
