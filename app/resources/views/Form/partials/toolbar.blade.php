{{--
/**
 * ===========================================================================================
 * ไฟล์: toolbar.blade.php
 * ===========================================================================================
 * คืออะไร: แถบเครื่องมือด้านบน (Sub-header) ของหน้าสร้างแบบสอบถาม
 * 
 * ทำไมต้องมี: ให้ผู้ใช้สลับโหมดดู (ออกแบบ/ตัวอย่าง/JSON) และบันทึกงาน
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php
 * 
 * ปุ่มต่างๆ:
 *    - กลับ: กลับไปหน้ารายการแบบสอบถาม
 *    - ออกแบบ: โหมดแก้ไขฟอร์ม (ปัจจุบัน)
 *    - ตัวอย่าง: เปิด modal preview ดูหน้าตาฟอร์มจริง
 *    - JSON: ดูโครงสร้างข้อมูลในรูปแบบ JSON
 *    - บันทึก: บันทึกแบบสอบถามลง database
 *    - เครื่องมือ (มือถือ): เปิดแถบเครื่องมือซ้าย
 *    - แก้ไข (มือถือ): เปิดแถบคุณสมบัติขวา
 */
--}}

{{-- Toolbar / Sub-header - แถบเครื่องมือด้านบน --}}
<div id="builderToolbar" class="bg-white border-b border-gray-200 h-12 flex items-center justify-between px-1 sm:px-4 shrink-0 z-30 overflow-x-auto">
    <div class="flex items-center h-full">
        
        {{-- ปุ่มเปิด Toolbox (แสดงเฉพาะมือถือ) --}}
        <button id="toggleToolboxBtn"
            class="h-full px-2 sm:px-4 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer lg:hidden">
            <i data-lucide="panel-left" class="w-4 h-4"></i>
            <span class="text-xs sm:text-sm">เครื่องมือ</span>
        </button>
        
        {{-- ปุ่มกลับไปหน้ารายการ --}}
        <a id="builderBackBtn" href="{{ route('Form.list') }}"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">กลับ</span>
        </a>
        
        <button id="designBtn"
            class="h-full px-2 sm:px-6 text-blue-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="pen-tool" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">ออกแบบ</span>
        </button>
        
        
        
        {{-- ปุ่มดูตัวอย่าง (เปิด Preview Modal) --}}
        <button id="previewBtn"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="eye" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">ตัวอย่าง</span>
        </button>

        <button id="customizeBtn"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="palette" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">ปรับแต่ง</span>
        </button>
        
        {{-- ปุ่มดู JSON (สำหรับ debug/ตรวจสอบโครงสร้างข้อมูล) --}}
        <button id="viewJsonBtn"
            class="h-full px-2 sm:px-6 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="code" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">JSON</span>
        </button>
        
        {{-- ปุ่มเปิด Properties (แสดงเฉพาะมือถือ) --}}
        <button id="togglePropertiesBtn"
            class="h-full px-2 sm:px-4 text-gray-600 hover:text-blue-600 hover:bg-blue-50 border-r border-gray-200 font-medium transition flex items-center gap-1 cursor-pointer lg:hidden">
            <i data-lucide="panel-right" class="w-4 h-4"></i>
            <span class="text-xs sm:text-sm">แก้ไข</span>
        </button>
    </div>
    
    {{-- ปุ่มบันทึก (ด้านขวา) --}}
    <div>
        <button id="saveBtn"
            class="px-2 sm:px-6 py-1.5 bg-white border border-blue-600 text-blue-600 hover:bg-blue-50 rounded font-medium transition flex items-center gap-1 cursor-pointer">
            <i data-lucide="save" class="w-4 h-4"></i> <span class="text-xs sm:text-sm">บันทึก</span>
        </button>
    </div>
</div>
