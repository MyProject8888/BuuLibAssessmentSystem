{{-- ====================================================================================== --}}
{{-- MODAL: Import User - นำเข้าข้อมูลผู้ใช้จากไฟล์ Excel/CSV                           --}}
{{-- ประกอบด้วย 4 modals: Upload, Preview, Success, Error                              --}}
{{-- ====================================================================================== --}}

{{-- ====================================================================================== --}}
{{-- MODAL 1: Import User Modal (อัปโหลดไฟล์)                                             --}}
{{-- ====================================================================================== --}}

{{-- Backdrop สำหรับ Import Modal: คลิกปิด modal ได้ --}}
<div id="importUserBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 9998; background-color: rgba(17, 24, 39, 0.5);" onclick="hideImportModal()"></div>

{{-- Modal Container: แสดงตรงกลางหน้าจอ --}}
<div id="importUserModal" tabindex="-1" aria-hidden="true"
    class="fixed inset-0 hidden w-full overflow-x-hidden overflow-y-auto flex items-start justify-center pt-16 sm:pt-24 md:pt-32 px-2 sm:px-4 pointer-events-none"
    style="z-index: 9999;">
    {{-- Modal Content: กว้าง responsive ตามขนาดหน้าจอ --}}
    <div class="relative w-full max-w-xs sm:max-w-sm md:max-w-md mx-auto pointer-events-auto"
        onclick="event.stopPropagation()">
        {{-- กล่อง Modal สีขาว มีเงา scroll ได้ถ้าเนื้อหาเกิน --}}
        <div class="relative bg-white rounded-lg shadow max-h-[85vh] overflow-y-auto">
            {{-- ปุ่มปิด (X) มุมขวาบน --}}
            <button type="button"
                class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center z-10"
                onclick="hideImportModal()">
                {{-- ไอคอน X --}}
                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 14 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                </svg>
                <span class="sr-only">Close modal</span>
            </button>

            {{-- เนื้อหา Modal --}}
            <div class="px-6 py-6 text-center">
                {{-- ไอคอน Cloud Upload ขนาดใหญ่ --}}
                <svg class="mx-auto mb-4 text-gray-400 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 20 16">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                </svg>

                {{-- หัวข้อ Modal --}}
                <h3 class="mb-4 text-lg font-medium text-gray-900">นำเข้าข้อมูลผู้ใช้</h3>
                {{-- คำอธิบายประเภทไฟล์ที่รองรับ --}}
                <p class="mb-5 text-sm text-gray-500">อัปโหลดไฟล์ Excel (.xlsx, .xls) หรือ CSV เพื่อนำเข้าข้อมูลผู้ใช้
                </p>

                {{-- ฟอร์มอัปโหลดไฟล์: ส่งไป route users.import --}}
                <form id="importForm" action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data"
                    onsubmit="return false;">
                    @csrf {{-- CSRF Token สำหรับความปลอดภัย --}}

                    {{-- กล่อง Drag & Drop / Click to Upload --}}
                    <div class="mb-4">
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">

                            {{-- สถานะ: ยังไม่ได้เลือกไฟล์ (แสดง placeholder) --}}
                            <div class="flex flex-col items-center justify-center pt-5 pb-6" id="upload-placeholder">
                                {{-- ไอคอน Cloud --}}
                                <svg class="w-8 h-8 mb-2 text-gray-500" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                </svg>
                                {{-- ข้อความให้คลิกเลือกไฟล์ --}}
                                <p class="mb-1 text-sm text-gray-500"><span
                                        class="font-semibold">คลิกเพื่อเลือกไฟล์</span></p>
                                {{-- แสดงประเภทไฟล์และขนาดที่รองรับ --}}
                                <p class="text-xs text-gray-500">.xlsx, .xls, .csv (สูงสุด 10MB)</p>
                            </div>

                            {{-- สถานะ: เลือกไฟล์แล้ว (ซ่อนไว้ก่อน) --}}
                            <div class="hidden flex-col items-center justify-center pt-5 pb-6" id="file-selected">
                                {{-- ไอคอนเครื่องหมายถูกสีเขียว --}}
                                <svg class="w-8 h-8 mb-2 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{-- แสดงชื่อไฟล์ที่เลือก (update โดย JS) --}}
                                <p class="mb-1 text-sm text-gray-700 font-semibold" id="file-name"></p>
                            </div>

                            {{-- Input file: ซ่อนไว้ (label ทำหน้าที่คลิกแทน) --}}
                            <input id="import-file-input" name="file" type="file" class="hidden"
                                accept=".xlsx,.xls,.csv" required onchange="handleFileSelect(this)">
                        </label>
                    </div>

                    {{-- Token สำหรับการ confirm import (ป้องกัน duplicate submission) --}}
                    <input type="hidden" id="import-token" name="token" value="">

                    {{-- ปุ่มด้านล่าง: Download Template และ Loading --}}
                    <div class="flex justify-center gap-3">
                        {{-- ปุ่มดาวน์โหลด Template Excel --}}
                        <a href="{{ route('users.template') }}"
                            class="py-2.5 px-5 text-sm font-medium text-gray-700 bg-white rounded-lg border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200">
                            {{-- ไอคอน Download --}}
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Template
                        </a>

                        {{-- Loading indicator: แสดงขณะกำลังอ่านไฟล์ (ซ่อนไว้ก่อน) --}}
                        <div id="importLoading" class="hidden py-2.5 px-5 text-sm font-medium text-gray-700">
                            {{-- ไอคอน Spinner หมุน --}}
                            <svg class="animate-spin h-5 w-5 inline mr-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            กำลังโหลด Preview...
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ====================================================================================== --}}
{{-- MODAL 2: Import Preview Modal - แสดงตัวอย่างข้อมูลก่อนนำเข้า                         --}}
{{-- ====================================================================================== --}}

{{-- Backdrop สำหรับ Preview Modal: ไม่สามารถคลิกปิดได้ (ต้องกดปุ่ม) --}}
<div id="importPreviewBackdrop" class="hidden fixed inset-0"
    style="z-index: 9999; background-color: rgba(0, 0, 0, 0.6);"></div>

{{-- Preview Modal Container --}}
<div id="importPreviewModal" class="hidden fixed inset-0 flex items-center justify-center p-4" style="z-index: 10000;">
    {{-- Modal Content: กว้างสุด 4xl, สูงสุด 90vh, ใช้ flexbox จัดการ overflow --}}
    <div class="bg-white rounded-lg max-w-4xl w-full p-4 shadow-xl max-h-[90vh] overflow-hidden flex flex-col">
        {{-- Header: ชื่อ Modal และปุ่มปิด --}}
        <div class="flex justify-between items-center mb-3 flex-shrink-0">
            <h3 class="font-bold text-lg">Preview ข้อมูลจากไฟล์</h3>
            {{-- ปุ่มปิด (X) --}}
            <button type="button" onclick="closePreview()"
                class="text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
        </div>

        {{-- พื้นที่แสดง Error/Warning Summary (ซ่อนไว้ก่อน) --}}
        <div id="importErrorSummary" class="hidden flex-shrink-0"></div>

        {{-- ตารางแสดง Preview Data: scroll ได้ทั้งแนวตั้งและแนวนอน --}}
        <div class="overflow-auto flex-1 border rounded min-h-0">
            <table class="min-w-full text-sm" id="importPreviewTable">
                {{-- หัวตาราง: สีทอง sticky ติดบนสุดเวลา scroll --}}
                <thead id="importPreviewHead" class="bg-[#FFD700] text-black sticky top-0"></thead>
                {{-- เนื้อหาตาราง: แสดงข้อมูลจากไฟล์ (populate โดย JS) --}}
                <tbody id="importPreviewBody"></tbody>
            </table>
        </div>

        {{-- Footer: ปุ่มยกเลิกและยืนยัน --}}
        <div class="mt-4 flex justify-end gap-3 flex-shrink-0">
            {{-- ปุ่มยกเลิก: กลับไป Upload Modal --}}
            <button type="button" onclick="cancelImportPreview()"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium">ยกเลิก</button>
            {{-- ปุ่มยืนยัน: ดำเนินการนำเข้าข้อมูล --}}
            <button type="button" id="confirmImportBtn" onclick="confirmImport()"
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-all">ยืนยันนำเข้า</button>
        </div>
    </div>
</div>

{{-- ====================================================================================== --}}
{{-- MODAL 3: Import Success Modal - แสดงผลลัพธ์เมื่อนำเข้าสำเร็จ                        --}}
{{-- ====================================================================================== --}}

{{-- Backdrop สำหรับ Success Modal: คลิกปิดได้ --}}
<div id="importSuccessBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeImportSuccessModal()"></div>

{{-- Success Modal Container --}}
<div id="importSuccessModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    {{-- Modal Content: กว้างสุด md, มี animation transform --}}
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">

        {{-- ปุ่มปิด (X) มุมขวาบน - สีขาวเพราะอยู่บน header สีเขียว --}}
        <button type="button" onclick="closeImportSuccessModal()"
            class="absolute top-3 right-3 text-white hover:text-gray-200 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Header: Gradient สีเขียว พร้อมไอคอนเครื่องหมายถูก --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-8 text-center relative">
            {{-- วงกลมสีขาวพร้อมไอคอน checkmark --}}
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            {{-- ข้อความหัวข้อ --}}
            <h3 class="text-white text-xl font-bold">นำเข้าข้อมูลสำเร็จ</h3>
        </div>

        {{-- Content: แสดงสถิติผลการนำเข้า (populate โดย JS) --}}
        <div class="px-6 py-6">
            <div id="importSuccessContent" class="text-center">
                {{-- Dynamic content: จำนวนรายการที่นำเข้าสำเร็จ/ล้มเหลว --}}
            </div>
        </div>

        {{-- Footer: ปุ่มตกลง --}}
        <div class="px-6 pb-6 flex justify-center">
            <button type="button" onclick="closeImportSuccessModal()"
                class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors">
                ตกลง
            </button>
        </div>
    </div>
</div>

{{-- ====================================================================================== --}}
{{-- MODAL 4: Import Error Modal - แสดงข้อผิดพลาดเมื่อนำเข้าล้มเหลว                       --}}
{{-- ====================================================================================== --}}

{{-- Backdrop สำหรับ Error Modal: คลิกปิดได้ --}}
<div id="importErrorBackdrop" class="hidden fixed inset-0 cursor-pointer"
    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.6);" onclick="closeImportErrorModal()"></div>

{{-- Error Modal Container --}}
<div id="importErrorModal" class="hidden fixed inset-0 flex items-center justify-center p-4 pointer-events-none"
    style="z-index: 10001;">
    {{-- Modal Content: กว้างสุด md, มี animation transform --}}
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden transform transition-all pointer-events-auto"
        onclick="event.stopPropagation()">

        {{-- ปุ่มปิด (X) มุมขวาบน - สีขาวเพราะอยู่บน header สีแดง --}}
        <button type="button" onclick="closeImportErrorModal()"
            class="absolute top-3 right-3 text-white hover:text-gray-200 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Header: Gradient สีแดง พร้อมไอคอนเตือน (warning triangle) --}}
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-8 text-center relative">
            {{-- วงกลมสีขาวพร้อมไอคอน warning --}}
            <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg">
                <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            {{-- ข้อความหัวข้อ --}}
            <h3 class="text-white text-xl font-bold">เกิดข้อผิดพลาด</h3>
        </div>

        {{-- Content: แสดงรายละเอียด error (populate โดย JS) --}}
        <div class="px-6 py-6">
            <div id="importErrorContent" class="text-center">
                {{-- Dynamic content: ข้อความ error, validation errors, etc. --}}
            </div>
        </div>

        {{-- Footer: ปุ่มปิดและลองใหม่ --}}
        <div class="px-6 pb-6 flex justify-center gap-3">
            {{-- ปุ่มปิด: ปิด modal ไปเลย --}}
            <button type="button" onclick="closeImportErrorModal()"
                class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                ปิด
            </button>
            {{-- ปุ่มลองใหม่: กลับไป Upload Modal เพื่อเลือกไฟล์ใหม่ --}}
            <button type="button" onclick="closeImportErrorAndRetry()"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                ลองใหม่
            </button>
        </div>
    </div>
</div>
