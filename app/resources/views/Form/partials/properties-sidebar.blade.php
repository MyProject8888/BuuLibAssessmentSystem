{{--
/**
 * ===========================================================================================
 * ไฟล์: properties-sidebar.blade.php
 * ===========================================================================================
 * คืออะไร: แถบคุณสมบัติด้านขวา (Properties Sidebar) สำหรับแก้ไขคำถามที่เลือก
 * 
 * ทำไมต้องมี: เมื่อผู้ใช้คลิกเลือกคำถามบน canvas จะแสดงแผงนี้
 *              ให้แก้ไขข้อความ, ตัวเลือก, การตั้งค่าต่างๆ
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php
 * 
 * โครงสร้าง:
 *    1. Common Fields - ช่องข้อมูลทั่วไป (ชื่อ, หัวข้อ, รายละเอียด)
 *    2. Options Group - ตัวเลือก (สำหรับ radio, checkbox, select)
 *    3. Rating Group - ตั้งค่า Rating Scale
 *    4. Slider Group - ตั้งค่า Slider
 *    5. Image Upload - อัพโหลดรูปภาพ
 *    6. Video Group - URL วิดีโอ YouTube
 *    7. Settings - Required, Panel Settings
 *    8. Skip Logic - เงื่อนไขข้ามหน้า
 *    9. Delete Button - ปุ่มลบคำถาม
 * 
 * JavaScript จะซ่อน/แสดง section ต่างๆ ตามประเภทคำถามที่เลือก
 */
--}}

{{-- Right Sidebar: Properties - แถบคุณสมบัติด้านขวา --}}
<aside id="propertiesSidebar" class="w-80 bg-white border-l border-gray-200 flex-col shrink-0 shadow-[-2px_0_5px_-2px_rgba(0,0,0,0.1)] z-20 hidden lg:flex fixed lg:static inset-y-0 right-0 top-20 lg:top-auto h-[calc(100vh-5rem)] lg:h-auto">
    {{-- หัวแถบ: Tab "General" --}}
    <div class="flex border-b border-gray-200">
        <button class="flex-1 py-3 text-sm font-semibold text-gray-800 border-b-2 border-blue-600 bg-blue-50/50 cursor-pointer">
            General
            <div class="text-[10px] font-normal text-gray-500">ทำเครื่องหมาย</div>
        </button>
    </div>

    {{-- ช่องค้นหาคุณสมบัติ --}}
    <div class="p-4 border-b border-gray-100">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input id="propSearch" type="text" placeholder="พิมพ์เพื่อค้นหา..."
                class="w-full pl-9 pr-3 py-2 bg-gray-100 border-none rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>
    </div>

    {{-- 
        propertiesPanel: แผงคุณสมบัติหลัก (ซ่อนเมื่อไม่ได้เลือกคำถาม)
        JavaScript จะ show/hide panel นี้ผ่าน selectElement()
    --}}
    <div id="propertiesPanel" class="flex-1 overflow-y-auto p-5 hidden">
        <div class="space-y-6">
            
            {{-- ส่วนที่ 1: Common Fields - ข้อมูลทั่วไป --}}
            
            {{-- propId: แสดง ID ของคำถาม (อ่านอย่างเดียว) --}}
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">ชื่อคำถาม</label>
                <input type="text" id="propId"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm text-gray-500"
                    readonly>
                <p class="text-[10px] text-gray-400">ทำเครื่องหมาย</p>
            </div>

            {{-- propLabel: หัวข้อ/ข้อความคำถาม --}}
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">หัวข้อคำถาม</label>
                <div class="bg-gray-50 p-2 rounded border border-gray-200">
                    <input type="text" id="propLabel"
                        class="w-full bg-transparent border-none text-sm focus:ring-0 p-0"
                        placeholder="ใส่หัวข้อคำถาม">
                </div>
                <p class="text-[10px] text-gray-400">ให้คะแนนชาไข่มุก</p>
            </div>

            {{-- propPlaceholder: รายละเอียดเพิ่มเติม/placeholder --}}
            <div class="space-y-1">
                <label class="block text-xs font-semibold text-gray-700">รายละเอียดคำถาม</label>
                <div id="propPlaceholderGroup" class="bg-gray-50 p-2 rounded border border-gray-200">
                    <textarea id="propPlaceholder" rows="2"
                        class="w-full bg-transparent border-none text-sm focus:ring-0 p-0 resize-none" placeholder="คำอธิบายเพิ่มเติม"></textarea>
                </div>
                <p class="text-[10px] text-gray-400">หวานเจี๊ยบ</p>
            </div>

            {{-- 
                ส่วนที่ 2: Options Group - จัดการตัวเลือก
                แสดงสำหรับ: radio, checkbox, select, multiselect, ranking
            --}}
            <div id="optionsGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">ตัวเลือก</label>
                {{-- optionsList: รายการตัวเลือก (สร้างโดย JavaScript) --}}
                <div id="optionsList" class="space-y-2"></div>
                {{-- ปุ่มเพิ่มตัวเลือก --}}
                <div class="flex">
                    <button id="addOptionBtn" type="button"
                        class="px-3 py-2 bg-white border border-gray-300 text-sm rounded-md text-blue-600 hover:bg-blue-50">+
                        เพิ่มตัวเลือก</button>
                </div>
            </div>

            {{-- 
                ส่วนที่ 3: Rating Group - ตั้งค่า Rating Scale
                แสดงสำหรับ: rating
            --}}
            <div id="ratingGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">Rating Scale</label>

                <div class="grid grid-cols-3 gap-3 items-center">
                    {{-- Start: ค่าเริ่มต้น --}}
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-600">Start</label>
                        <input id="propRatingStart" type="number" min="1" value="1"
                            class="w-full px-2 py-1 bg-white border border-gray-200 rounded text-sm text-gray-700">
                    </div>

                    {{-- Count: จำนวนตัวเลือก --}}
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-gray-600">Count</label>
                        <div class="flex items-center gap-2">
                            <input id="propRatingCount" type="number" min="1" max="6" value="5"
                                class="w-20 px-2 py-1 bg-white border border-gray-200 rounded text-sm text-gray-700">
                        </div>
                    </div>

                    {{-- Max: ค่าสูงสุด (คำนวณอัตโนมัติ) --}}
                    <div class="text-right">
                        <label class="text-xs font-semibold text-gray-600">Max</label>
                        <div class="text-sm font-medium text-gray-700"> <span id="propRatingMax">5</span></div>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-2">กำหนดจำนวนตัวเลือกได้สูงสุด 6 ตัว — Max = Start + Count - 1</p>
            </div>

            {{-- 
                ส่วนที่ 4: Slider Group - ตั้งค่า Slider
                แสดงสำหรับ: slider
            --}}
            <div id="sliderGroup" class="hidden space-y-3">
                <label class="block text-xs font-semibold text-gray-700">Slider Settings</label>
                {{-- Min: ค่าต่ำสุด --}}
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Min: <span id="propSliderMin">0</span></div>
                    <button id="sliderMinDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderMinIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                {{-- Max: ค่าสูงสุด --}}
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Max: <span id="propSliderMax">100</span></div>
                    <button id="sliderMaxDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderMaxIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                {{-- Step: ค่าเพิ่มทีละ --}}
                <div class="flex items-center gap-3">
                    <div class="text-sm text-gray-700">Step: <span id="propSliderStep">1</span></div>
                    <button id="sliderStepDecrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">-</button>
                    <button id="sliderStepIncrease" type="button"
                        class="px-2 py-1 bg-white border border-gray-300 rounded text-sm">+</button>
                </div>
                <p class="text-xs text-gray-400">ปรับค่าต่ำสุด สูงสุด และขั้นตอนของ Slider</p>
            </div>

            {{-- 
                ส่วนที่ 5: Image Upload - อัพโหลดรูปภาพ
                แสดงสำหรับ: image, image_display
            --}}
            <div id="imageUploadGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">รูปภาพ (อัปโหลดได้หลายรูป)</label>
                <input id="propImageFiles" type="file" accept="image/*" multiple
                    class="w-full text-sm text-gray-700">
                {{-- propImagePreview: แสดง preview รูปที่อัพโหลด --}}
                <div id="propImagePreview" class="grid grid-cols-4 gap-2 mt-2"></div>
            </div>

            {{-- 
                ส่วนที่ 6: Video Group - URL วิดีโอ YouTube
                แสดงสำหรับ: video
            --}}
            <div id="videoGroup" class="hidden space-y-2">
                <label class="block text-xs font-semibold text-gray-700">YouTube URL</label>
                <input id="propVideoUrl" type="text"
                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded text-sm"
                    placeholder="วางลิงก์ YouTube ที่นี่ เช่น https://youtu.be/VIDEOID">
                {{-- propVideoPreview: แสดง preview วิดีโอ --}}
                <div id="propVideoPreview" class="mt-2"></div>
                <p class="text-xs text-gray-400">ผู้สร้างวาง URL แล้วผู้ตอบจะสามารถดูวิดีโอได้</p>
            </div>

            {{-- 
                ส่วนที่ 7: Settings - การตั้งค่าทั่วไป
            --}}
            <div class="space-y-3 pt-4 border-t border-gray-100">
                {{-- propRequired: จำเป็นต้องตอบหรือไม่ --}}
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="propRequired"
                        class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-sm text-gray-700">ต้องการ (Required)</span>
                </label>
                
                {{-- 
                    Panel Settings - ตั้งค่าเฉพาะ paneldynamic
                    แสดงสำหรับ: paneldynamic
                --}}
                <div id="panelSettingsGroup" class="hidden mt-4 space-y-3">
                    <label class="block text-xs font-semibold text-gray-700">Panel Settings</label>
                    {{-- จำนวนชุดเริ่มต้น --}}
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 w-32">Instances</label>
                        <input id="propPanelCount" type="number" min="1" value="1"
                            class="w-24 px-2 py-1 border border-gray-200 rounded text-sm">
                    </div>
                    {{-- อนุญาตให้ผู้ตอบเพิ่มชุด --}}
                    <div class="flex items-center gap-2">
                        <input id="propPanelAllowAdd" type="checkbox" class="w-5 h-5">
                        <label class="text-sm text-gray-600">Allow respondent to add panels</label>
                    </div>
                    {{-- อนุญาตให้ผู้ตอบลบชุด --}}
                    <div class="flex items-center gap-2">
                        <input id="propPanelAllowRemove" type="checkbox" class="w-5 h-5">
                        <label class="text-sm text-gray-600">Allow respondent to remove panels</label>
                    </div>
                    {{-- ข้อความปุ่มเพิ่มชุด --}}
                    <div>
                        <label class="text-sm text-gray-600">Add button Text</label>
                        <input id="propPanelAddRowText" type="text"
                            class="w-full px-2 py-1 border border-gray-200 rounded text-sm"
                            placeholder="เพิ่มชุดคำถาม">
                    </div>
                </div>
            </div>

            {{-- 
                ส่วนที่ 8: Skip Logic - เงื่อนไขข้ามหน้า
                แสดงสำหรับ: radio, checkbox, boolean
            --}}
            <div id="skipLogicGroup" class="hidden space-y-3 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-semibold text-gray-700">
                        <i data-lucide="git-branch" class="w-4 h-4 inline mr-1"></i>
                        Skip Logic (ข้ามไปหน้าอื่น)
                    </label>
                    {{-- toggle เปิด/ปิด Skip Logic --}}
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="propSkipLogicEnabled" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <span class="text-xs text-gray-500">เปิดใช้งาน</span>
                    </label>
                </div>
                
                {{-- skipLogicSettings: ตั้งค่าเงื่อนไข (ซ่อนจนกว่าจะเปิดใช้งาน) --}}
                <div id="skipLogicSettings" class="hidden space-y-3">
                    <p class="text-xs text-gray-500">กำหนดว่าเมื่อเลือกคำตอบใด เมื่อกด "ถัดไป" ให้ข้ามไปหน้าไหน</p>
                    
                    {{-- skipLogicRules: รายการเงื่อนไข (สร้างโดย JavaScript) --}}
                    <div id="skipLogicRules" class="space-y-3">
                        {{-- Rules will be rendered dynamically by skip-logic.blade.php --}}
                    </div>
                    
                    {{-- ปุ่มเพิ่มเงื่อนไข --}}
                    <button id="addSkipRuleBtn" type="button"
                        class="w-full px-3 py-2 bg-blue-50 border border-blue-200 text-sm rounded-md text-blue-600 hover:bg-blue-100 flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        เพิ่มเงื่อนไข
                    </button>
                </div>
            </div>

            {{-- 
                ส่วนที่ 9: Delete Button - ปุ่มลบคำถาม
            --}}
            <div class="pt-6 mt-4 border-t border-gray-100">
                <button id="deleteBtn"
                    class="w-full py-2 px-4 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-md text-sm font-medium transition flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="trash-2" class="w-4 h-4"></i> ลบคำถามนี้
                </button>
            </div>
        </div>
    </div>

    {{-- 
        noSelection: แสดงเมื่อไม่ได้เลือกคำถาม
        JavaScript จะสลับระหว่าง propertiesPanel และ noSelection
    --}}
    <div id="noSelection"
        class="flex-1 flex flex-col items-center justify-center text-gray-400 p-8 text-center bg-gray-50/30">
        <i data-lucide="mouse-pointer-click" class="w-12 h-12 mb-3 opacity-20"></i>
        <p class="text-sm">เลือกคำถามเพื่อแก้ไขคุณสมบัติ</p>
    </div>
</aside>
