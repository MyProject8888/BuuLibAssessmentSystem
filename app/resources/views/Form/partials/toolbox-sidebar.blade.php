{{--
/**
 * ===========================================================================================
 * ไฟล์: toolbox-sidebar.blade.php
 * ===========================================================================================
 * คืออะไร: แถบเครื่องมือด้านซ้าย (Toolbox) ที่มีรายการประเภทคำถามให้ลาก
 * 
 * ทำไมต้องมี: ให้ผู้ใช้เลือกประเภทคำถามที่ต้องการ แล้วลากไปวางบน canvas
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php
 * 
 * การทำงาน:
 *    - ทุกรายการมี attribute draggable="true" และ data-type="ประเภท"
 *    - เมื่อลาก JavaScript จะอ่าน data-type และสร้างคำถามประเภทนั้น
 *    - มีช่องค้นหา (toolSearch) สำหรับกรองรายการ
 * 
 * ประเภทคำถาม:
 *    - radio: ตัวเลือกเดียว
 *    - rating: ให้คะแนน
 *    - checkbox: ตัวเลือกหลายข้อ
 *    - select: dropdown เลือกอันเดียว
 *    - multiselect: dropdown เลือกหลายอัน
 *    - boolean: ใช่/ไม่ใช่
 *    - file: อัพโหลดไฟล์
 *    - image: รูปภาพให้เลือก
 *    - ranking: จัดลำดับ
 *    - text: ช่องกรอกข้อความสั้น
 *    - textarea: ช่องกรอกข้อความยาว
 *    - image_display: รูปภาพแสดงอย่างเดียว
 *    - video: วิดีโอ YouTube
 *    - paneldynamic: ชุดคำถามย่อย
 */
--}}

{{-- Left Sidebar: Toolbox - แถบเครื่องมือด้านซ้าย --}}
<aside id="toolboxSidebar" class="w-72 bg-white border-r border-gray-200 flex-col shrink-0 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] z-20 hidden lg:flex fixed lg:static inset-y-0 left-0 top-32 lg:top-auto h-[calc(100vh-8rem)] lg:h-auto">
    {{-- ช่องค้นหาเครื่องมือ --}}
    <div class="p-4 border-b border-gray-100">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
            <input id="toolSearch" type="text" placeholder="search"
                class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>
    
    {{-- รายการเครื่องมือ (ลากได้) --}}
    <div class="flex-1 overflow-y-auto">
        <div class="flex flex-col">
            {{-- Radio Button - ตัวเลือกเดียว (วงกลม) --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="radio">
                <i data-lucide="circle-dot" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Radio button</span>
            </div>
            
            {{-- Rating Scale - ให้คะแนน --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="rating">
                <i data-lucide="star" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Rating Scale</span>
            </div>
            
            {{-- Slider - ตัวเลื่อน (ปิดใช้งานชั่วคราว) --}}
            {{-- <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="slider">
                <i data-lucide="sliders-horizontal" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Slider</span>
            </div> --}}
            
            {{-- Checkboxes - ตัวเลือกหลายข้อ --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="checkbox">
                <i data-lucide="check-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Checkboxes</span>
            </div>
            
            {{-- Dropdowns - เลือกอันเดียว --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="select">
                <i data-lucide="chevron-down-square" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Dropdowns</span>
            </div>
            
            {{-- Multi-Select Dropdown - เลือกหลายอัน --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="multiselect">
                <i data-lucide="list-plus" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Multi-Select Dropdown</span>
            </div>
            
            {{-- Yes/No (Boolean) - ใช่/ไม่ใช่ --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="boolean">
                <i data-lucide="toggle-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Yes/No (Boolean)</span>
            </div>
            
            {{-- File Upload - อัพโหลดไฟล์ --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="file">
                <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">File Upload</span>
            </div>
            
            {{-- Image Picker - รูปภาพให้เลือก --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="image">
                <i data-lucide="image" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Image Picker</span>
            </div>
            
            {{-- Ranking - จัดลำดับ --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="ranking">
                <i data-lucide="list-ordered" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Ranking</span>
            </div>
           
            {{-- Single Input - ช่องกรอกข้อความสั้น --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="text">
                <i data-lucide="type" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Single Input</span>
            </div>
            
            {{-- Long Text - ช่องกรอกข้อความยาว --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="textarea">
                <i data-lucide="align-left" class="w-5 h-5 text-blue-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Long Text</span>
            </div>

            <!-- <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="textblock">
                <i data-lucide="align-left" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Text (ข้อความเฉยๆ)</span>
            </div> -->
            
            {{-- Display-only image - รูปภาพแสดงอย่างเดียว (ไอคอนสีเขียว = ไม่ใช่คำถาม) --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="image_display">
                <i data-lucide="image" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Image (แปะรูปเฉยๆ)</span>
            </div>
            
            {{-- YouTube video - วิดีโอ YouTube (ไอคอนสีเขียว = ไม่ใช่คำถาม) --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="video">
                <i data-lucide="film" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">YouTube (วิดีโอ)</span>
            </div>
            
            {{-- Panel - ชุดคำถามย่อย (ไอคอนสีเขียว = พิเศษ) --}}
            <div class="draggable-item flex items-center gap-4 px-6 py-4 hover:bg-blue-50 border-b border-gray-50 transition group"
                draggable="true" data-type="paneldynamic">
                <i data-lucide="layers" class="w-5 h-5 text-green-600 group-hover:scale-110 transition"></i>
                <span class="text-gray-700 font-medium">Panel (ชุดคำถามย่อย)</span>
            </div>
        </div>
    </div>
</aside>
