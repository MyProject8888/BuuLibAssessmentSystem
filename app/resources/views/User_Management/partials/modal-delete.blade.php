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
        {{-- Header: พื้นหลังไล่สี (จะเปลี่ยนตาม action) --}}
        <div id="deleteModalHeader" class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            {{-- ไอคอนสำหรับลบจริง (สีแดง) --}}
            <div id="deleteIconDelete" class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
                </svg>
            </div>
            {{-- ไอคอนสำหรับซ่อน (สีเหลือง) - ซ่อนไว้ก่อน --}}
            <div id="deleteIconHide" class="hidden mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            </div>
            {{-- หัวข้อ (จะเปลี่ยนตาม action) --}}
            <h3 id="deleteModalTitle" class="text-white text-xl font-bold">ยืนยันการลบผู้ใช้</h3>
        </div>

        {{-- Content: เนื้อหาคำถามยืนยัน --}}
        <div class="px-6 py-6">
            <div class="text-center">
                {{-- Loading indicator --}}
                <div id="deleteModalLoading" class="hidden py-4">
                    <svg class="animate-spin h-8 w-8 mx-auto text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-2 text-gray-500">กำลังตรวจสอบ...</p>
                </div>

                {{-- Content area (จะแสดงหลังตรวจสอบเสร็จ) --}}
                <div id="deleteModalContent">
                    <p id="deleteModalMessage" class="text-gray-600 mb-4">คุณต้องการลบผู้ใช้นี้หรือไม่?</p>
                    {{-- กล่องแสดงชื่อผู้ใช้ที่จะลบ --}}
                    <div id="deleteUserBox" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-center gap-2">
                            {{-- ไอคอนผู้ใช้ --}}
                            <svg class="w-5 h-5 text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 14 18">
                                <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                            </svg>
                            {{-- ชื่อผู้ใช้ (จะถูกเติมค่าจาก JS) --}}
                            <span id="deleteUserName" class="font-semibold text-red-700"></span>
                        </div>
                    </div>
                    {{-- ข้อมูลเพิ่มเติมสำหรับกรณีซ่อน --}}
                    <div id="deleteHideInfo" class="hidden bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4 text-left">
                        <p class="text-amber-800 text-sm">
                            <strong>หมายเหตุ:</strong> ผู้ใช้นี้มีแบบประเมินที่สร้างไว้ <span id="formCount" class="font-semibold"></span> รายการ
                            เพื่อรักษาความสมบูรณ์ของข้อมูล ผู้ใช้จะถูก<strong>ซ่อน</strong>แทนการลบ
                        </p>
                        <p class="text-amber-600 text-xs mt-1">คุณสามารถกู้คืนผู้ใช้นี้ได้ในภายหลัง</p>
                    </div>
                    {{-- คำเตือน --}}
                    <p id="deleteWarningText" class="text-sm text-gray-500">การดำเนินการนี้ไม่สามารถย้อนกลับได้</p>
                </div>
            </div>
        </div>

        {{-- Footer: ปุ่มยกเลิกและยืนยัน --}}
        <div id="deleteModalFooter" class="px-6 pb-6 flex justify-center gap-3">
            {{-- ปุ่มยกเลิก --}}
            <button type="button" onclick="closeDeleteConfirmModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ยกเลิก
            </button>
            {{-- ปุ่มยืนยัน (เรียก JS function) --}}
            <button type="button" id="confirmDeleteBtn" onclick="confirmDeleteUser()"
                class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                ยืนยันลบ
            </button>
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
                {{-- คำเตือนเกี่ยวกับการซ่อนแทนลบ --}}
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                    <p class="text-sm text-amber-700">
                        <strong>หมายเหตุ:</strong> ผู้ใช้ที่มีแบบประเมินที่สร้างไว้จะถูก<strong>ซ่อน</strong>แทนการลบ เพื่อรักษาความสมบูรณ์ของข้อมูล
                    </p>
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

{{-- ====================================================================================== --}}
{{-- Toggle Status Confirm Modal: ยืนยันการเปลี่ยนสถานะผู้ใช้                              --}}
{{-- ====================================================================================== --}}

{{-- Backdrop: พื้นหลังสีดำโปร่งแสง คลิกเพื่อปิด modal --}}
<div id="toggleStatusBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeToggleStatusModal()"></div>

{{-- Toggle Status Confirm Modal --}}
<div id="toggleStatusModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    {{-- Modal Card: กล่องขาวตรงกลาง --}}
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">
        {{-- Header: พื้นหลังไล่สี (จะเปลี่ยนตามสถานะ) --}}
        <div id="toggleStatusHeader" class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-8 text-center relative">
            {{-- ไอคอนสำหรับเปิดใช้งาน (สีเขียว) --}}
            <div id="toggleIconActivate" class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            {{-- ไอคอนสำหรับปิดใช้งาน (สีแดง) - ซ่อนไว้ก่อน --}}
            <div id="toggleIconDeactivate" class="hidden mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            {{-- หัวข้อ (จะเปลี่ยนตามสถานะ) --}}
            <h3 id="toggleStatusTitle" class="text-white text-xl font-bold">ยืนยันการเปิดใช้งาน</h3>
        </div>

        {{-- Content: เนื้อหาคำถามยืนยัน --}}
        <div class="px-6 py-6">
            <div class="text-center">
                <p id="toggleStatusMessage" class="text-gray-600 mb-4">คุณต้องการเปิดใช้งานผู้ใช้นี้หรือไม่?</p>
                {{-- กล่องแสดงชื่อผู้ใช้ --}}
                <div id="toggleUserBox" class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-center gap-2">
                        {{-- ไอคอนผู้ใช้ --}}
                        <svg id="toggleUserIcon" class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 14 18">
                            <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                        </svg>
                        {{-- ชื่อผู้ใช้ (จะถูกเติมค่าจาก JS) --}}
                        <span id="toggleUserName" class="font-semibold text-green-700"></span>
                    </div>
                </div>
                {{-- ข้อความสถานะ --}}
                <p id="toggleStatusDescription" class="text-sm text-gray-500">ผู้ใช้จะสามารถเข้าสู่ระบบได้</p>
            </div>
        </div>

        {{-- Footer: ปุ่มยกเลิกและยืนยัน --}}
        <div class="px-6 pb-6 flex justify-center gap-3">
            {{-- ปุ่มยกเลิก --}}
            <button type="button" onclick="closeToggleStatusModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ยกเลิก
            </button>
            {{-- ปุ่มยืนยัน (เรียก JS function) --}}
            <button type="button" id="confirmToggleStatusBtn" onclick="confirmToggleStatus()"
                class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                ยืนยันเปิดใช้งาน
            </button>
        </div>
    </div>
</div>
