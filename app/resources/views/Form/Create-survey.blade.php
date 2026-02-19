{{--
/**
 * ===========================================================================================
 * ไฟล์: Create-survey.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าหลักสำหรับสร้างและแก้ไขแบบสอบถาม (Survey Builder)
 * 
 * ทำไมต้องมี: เป็นเครื่องมือให้ผู้ดูแลระบบ/ผู้สร้าง สามารถออกแบบแบบสอบถามได้
 *              โดยไม่ต้องเขียนโค้ด (Drag & Drop / Point & Click)
 * 
 * มาจากไหน: 
 *    - เข้าถึงผ่าน Route: /Form/create (สร้างใหม่)
 *    - หรือ /Form/{id}/edit (แก้ไขแบบเดิม)
 * 
 * โครงสร้างหน้า (3 คอลัมน์):
 *    1. Toolbox Sidebar (ซ้าย) - รายการประเภทคำถามให้ลาก
 *    2. Canvas (กลาง) - พื้นที่วางคำถาม
 *    3. Properties Sidebar (ขวา) - ตั้งค่าคำถามที่เลือก
 * 
 * ส่วนประกอบหลัก:
 *    - Toolbar: แถบเครื่องมือด้านบน (บันทึก, ตัวอย่าง, JSON)
 *    - Modals: หน้าต่างลอย (preview, JSON, จัดการ)
 *    - Scripts: JavaScript สำหรับการทำงานทั้งหมด
 */
--}}

@extends('Layouts.HeadLayout')

@section('title', 'จัดการแบบสำรวจ')
<title>ระบบบริหารการจัดการแบบประเมิน</title>

{{-- โหลด CSS เฉพาะหน้านี้ - กำหนดรูปแบบการแสดงผล --}}
@push('css')
    <link rel="stylesheet" href="{{ asset('css/create-survey.css') }}?v={{ time() }}">
@endpush

{{-- ===========================================================================================
     ส่วนที่ 1: Content หลัก - โครงสร้าง 3 คอลัมน์
     ===========================================================================================
     การจัดวาง:
        - ใช้ Flexbox จัดเป็น 3 ส่วน
        - Sidebar ซ้าย-ขวา: ความกว้างคงที่ (hidden บนมือถือ)
        - Canvas กลาง: ยืดหดตามพื้นที่ที่เหลือ
--}}
@section('content')
<div id="builderScope" class="flex flex-col h-[calc(100vh-5rem)]">
    {{-- แถบเครื่องมือด้านบน (Sub-header) --}}
    @include('Form.partials.toolbar')

    <div class="flex-1 flex overflow-hidden">
        {{-- Sidebar ซ้าย: รายการเครื่องมือ (ประเภทคำถามให้ลาก) --}}
        @include('Form.partials.toolbox-sidebar')

        {{-- พื้นที่กลาง: Canvas สำหรับวางคำถาม --}}
        @include('Form.partials.canvas')

        {{-- Sidebar ขวา: แผงคุณสมบัติ (ตั้งค่าคำถามที่เลือก) --}}
        @include('Form.partials.properties-sidebar')
    </div>
</div>

{{-- ===========================================================================================
     ส่วนที่ 2: Modals - หน้าต่างลอยต่างๆ
     ===========================================================================================
     ทำไมต้องมี: แสดงเนื้อหาเพิ่มเติมโดยไม่ต้องออกจากหน้า
        - manage-survey-modal: ตั้งค่าก่อนบันทึก (วันที่, limit, บทบาท)
        - preview-modal: ดูตัวอย่างแบบสอบถาม
        - json-modal: ดูโครงสร้าง JSON (สำหรับ debug)
--}}
@include('Form.partials.modals.manage-survey-modal')
@include('Form.partials.modals.preview-modal')
@include('Form.partials.modals.json-modal')
@include('Form.partials.modals.theme-modal')

<div id="leaveConfirmModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 backdrop-blur-sm p-4 sm:p-6">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i> ออกโดยไม่บันทึก?
            </h3>
            <button id="leaveConfirmCloseBtn" type="button" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <i data-lucide="x" class="w-4 h-4 text-gray-500"></i>
            </button>
        </div>
        <div class="p-4">
            <p class="text-sm text-gray-600">คุณมีการแก้ไขที่ยังไม่ได้บันทึก หากออกจากหน้านี้ข้อมูลที่แก้ไขจะหายไป</p>
        </div>
        <div class="p-4 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-2">
            <button id="leaveConfirmCancelBtn" type="button" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-sm">ยกเลิก</button>
            <button id="leaveConfirmLeaveBtn" type="button" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-medium text-sm">ออกจากหน้านี้</button>
        </div>
    </div>
</div>

{{-- ===========================================================================================
     ส่วนที่ 3: JavaScript Files - โค้ดควบคุมการทำงาน
     ===========================================================================================
     ลำดับการโหลดสำคัญ:
        1. survey-state: สถานะหลัก (pages, elements, selectedId)
        2. drag-drop: ลาก & วางคำถาม
        3. render-helpers: ฟังก์ชันช่วยสร้าง HTML
        4. element-operations: เพิ่ม/ลบ/แก้ไขคำถาม
        5. selection-properties: แผงคุณสมบัติ
        6. child-panel-helpers: จัดการคำถามย่อยใน Panel
        7. skip-logic: เงื่อนไขข้ามหน้า
        8. preview-logic: ระบบดูตัวอย่าง
        9. json-logic: แสดง/คัดลอก JSON
        10. manage-modal-logic: บันทึก/เผยแพร่
--}}
@include('Form.partials.scripts.survey-state')
@include('Form.partials.scripts.drag-drop')
@include('Form.partials.scripts.render-helpers')
@include('Form.partials.scripts.element-operations')
@include('Form.partials.scripts.selection-properties')
@include('Form.partials.scripts.child-panel-helpers')
@include('Form.partials.scripts.skip-logic')
@include('Form.partials.scripts.preview-logic')
@include('Form.partials.scripts.json-logic')
@include('Form.partials.scripts.theme-logic')
@include('Form.partials.scripts.manage-modal-logic')

@include('Loading')

@endsection
