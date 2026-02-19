{{--
/**
 * ===========================================================================================
 * ไฟล์: canvas.blade.php
 * ===========================================================================================
 * คืออะไร: พื้นที่ทำงานกลาง (Canvas) สำหรับสร้างและแก้ไขแบบสอบถาม
 * 
 * ทำไมต้องมี: เป็นพื้นที่หลักที่ผู้ใช้จะลากคำถามมาวาง, แก้ไขหัวข้อ, และจัดการหน้า
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php (หน้าสร้าง/แก้ไขฟอร์ม)
 * 
 * โครงสร้าง:
 *    1. Survey Title Block - ช่องใส่ชื่อและคำอธิบายแบบสอบถาม
 *    2. Page Block - แถบจัดการหน้า และพื้นที่วางคำถาม
 *    3. dropZone - พื้นที่ drop คำถาม (ลากจาก Toolbox มาวาง)
 *    4. Mobile FAB - ปุ่มลอยสำหรับมือถือ
 */
--}}

{{-- Center: Canvas - พื้นที่ทำงานหลัก --}}
<main class="flex-1 overflow-y-auto p-4 sm:p-8 relative" style="background-color: var(--bg-soft); min-height: calc(100vh - 5rem);">
    <div id="surveyBuilderScope" class="max-w-4xl mx-auto flex flex-col gap-4 sm:gap-6 pb-24 lg:pb-20">

        {{-- 
            ส่วนที่ 1: Survey Title Block
            - ช่องใส่ชื่อแบบสอบถาม (surveyTitle)
            - ช่องใส่คำอธิบาย (surveyDesc)
            - มีแถบสีน้ำเงินด้านบนเป็นจุดเด่น
        --}}
        <div class="rounded-lg border border-gray-200 shadow-sm p-0 overflow-hidden" style="background-color: var(--color-secondary);">
            <div class="h-2 w-full" style="background-color: var(--color-third);"></div>
            <div class="p-4 sm:p-6">
                {{-- ช่องชื่อแบบสอบถาม --}}
                <input type="text" id="surveyTitle"
                    class="w-full text-xl sm:text-2xl font-bold text-gray-800 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1 mb-2"
                    placeholder="ชื่อแบบสำรวจ">
                {{-- ช่องคำอธิบาย --}}
                <input type="text" id="surveyDesc"
                    class="w-full text-gray-500 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none transition px-2 py-1"
                    placeholder="คำอธิบาย">
            </div>
        </div>

        {{-- 
            ส่วนที่ 2: Page Block - พื้นที่จัดการหน้าและคำถาม
        --}}
        <div class="bg-white rounded-lg border border-blue-200 shadow-sm p-0 overflow-hidden">
            {{-- หัวกรอบ: แถบจัดการหน้า --}}
            <div class="p-3 sm:p-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-0 bg-gray-50">
                <div class="flex items-center gap-2 sm:gap-4 flex-wrap">
                    <h3 id="pageTitle" class="font-semibold text-gray-700 text-sm sm:text-base">หน้าที่ 1</h3>
                    {{-- pagesBar: แถบปุ่มสลับหน้า (สร้างโดย JavaScript) --}}
                    <div id="pagesBar" class="flex items-center gap-1 sm:gap-2 flex-wrap"></div>
                </div>
                <div class="flex items-center gap-2 sm:gap-4">
                    <span class="text-xs text-gray-400 hidden sm:inline">คำอธิบาย</span>
                    {{-- ปุ่มเพิ่มหน้าใหม่ --}}
                    <button id="addPageBtn" type="button"
                        class="px-2 sm:px-3 py-1 bg-white border border-gray-300 rounded text-xs sm:text-sm text-blue-600 hover:bg-blue-50 cursor-pointer">+
                        เพิ่มหน้า</button>
                </div>
            </div>
            
            {{-- 
                dropZone: พื้นที่วางคำถาม
                - ผู้ใช้ลากคำถามจาก Toolbox มาวางที่นี่
                - JavaScript จะสร้าง card คำถามที่นี่
            --}}
            <div id="dropZone" class="p-4 sm:p-6 min-h-[200px] sm:min-h-[300px] flex flex-col gap-3 sm:gap-4">
                {{-- Empty State: แสดงเมื่อยังไม่มีคำถาม --}}
                <div id="emptyState"
                    class="flex flex-col items-center justify-center h-32 sm:h-48 text-gray-400 border-2 border-dashed border-gray-200 rounded-lg bg-gray-50/50">
                    <i data-lucide="mouse-pointer-2" class="w-8 h-8 sm:w-10 sm:h-10 mb-2 opacity-50"></i>
                    <p class="text-sm sm:text-base text-center px-4">ลากคำถามมาวางที่นี่<br class="sm:hidden"><span class="text-xs text-gray-300 sm:hidden">หรือกดปุ่ม + ด้านล่าง</span></p>
                </div>
            </div>
            
            {{-- ปุ่มเพิ่มคำถาม (ด้านล่าง canvas) --}}
            <div class="p-3 sm:p-4 border-t border-gray-100 bg-gray-50 flex justify-center">
                <div class="w-full flex flex-col sm:flex-row gap-2">
                    <button id="addQuestionBtn" type="button"
                        class="w-full py-2 sm:py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-blue-600 font-semibold hover:bg-blue-50 transition flex items-center justify-center gap-2 cursor-pointer text-sm sm:text-base">
                        เพิ่มหัวข้อ <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                    </button>
                    <button id="addTextBlockBtn" type="button"
                        class="w-full py-2 sm:py-3 bg-white border border-gray-300 rounded-lg shadow-sm text-emerald-700 font-semibold hover:bg-emerald-50 transition flex items-center justify-center gap-2 cursor-pointer text-sm sm:text-base">
                        เพิ่มข้อความ <i data-lucide="align-left" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
            
        </div>

    </div>

    {{-- 
        ส่วนที่ 3: Mobile FAB (Floating Action Button)
        - แสดงเฉพาะบนมือถือ (หน้าจอเล็กกว่า 1024px)
        - fabToolbox: ปุ่มเปิดแถบเครื่องมือซ้าย
        - fabProperties: ปุ่มเปิดแถบคุณสมบัติขวา (แสดงเมื่อเลือกคำถาม)
    --}}
    <div class="fixed bottom-20 right-4 flex flex-col gap-3 lg:hidden z-30">
        {{-- ปุ่มเปิด Toolbox (สีน้ำเงิน เครื่องหมาย +) --}}
        <button id="fabToolbox" type="button"
            class="w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 transition active:scale-95">
            <i data-lucide="plus" class="w-6 h-6"></i>
        </button>
        {{-- ปุ่มเปิด Properties (สีขาว ไอคอนเฟือง) - ซ่อนโดย default --}}
        <button id="fabProperties" type="button"
            class="w-12 h-12 bg-white text-blue-600 border border-blue-200 rounded-full shadow-lg flex items-center justify-center hover:bg-blue-50 transition active:scale-95 hidden">
            <i data-lucide="settings" class="w-5 h-5"></i>
        </button>
    </div>
</main>
