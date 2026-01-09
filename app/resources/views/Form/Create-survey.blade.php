{{--
/**
 * ===========================================================================================
 * ไฟล์: Create-survey.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าสร้าง/แก้ไขแบบสอบถาม (Form Builder)
 * 
 * ทำไมต้องมี: เป็นหน้าหลักสำหรับผู้สร้างแบบสอบถาม
 *              - ลากวางคำถาม (Drag & Drop)
 *              - ตั้งค่าคุณสมบัติ
 *              - Preview ก่อนเผยแพร่
 *              - บันทึกลงฐานข้อมูล
 * 
 * มาจากไหน: เมื่อกดปุ่ม "สร้างแบบประเมิน" จาก List-survey
 *            Route: /Form/create หรือ /Form/{id}/edit
 * 
 * โครงสร้างหน้าจอ:
 *    ┌─────────────────────────────────────────┐
 *    │           Toolbar (ด้านบน)               │
 *    ├─────┬───────────────────────────┬───────┤
 *    │     │                           │       │
 *    │Toolbox│       Canvas            │Properties│
 *    │(ซ้าย) │    (ตรงกลาง)            │ (ขวา)  │
 *    │     │                           │       │
 *    └─────┴───────────────────────────┴───────┘
 * 
 * Partials ที่ใช้:
 *    - toolbar.blade.php: แถบเครื่องมือด้านบน
 *    - toolbox-sidebar.blade.php: แถบเครื่องมือซ้าย (ลากคำถาม)
 *    - canvas.blade.php: พื้นที่วางคำถาม
 *    - properties-sidebar.blade.php: แก้ไขคุณสมบัติคำถาม
 * 
 * Scripts ที่ใช้:
 *    - survey-state.blade.php: จัดการ state (elements, pages)
 *    - drag-drop.blade.php: ลากวางคำถาม
 *    - render-helpers.blade.php: วาด element บน canvas
 *    - element-operations.blade.php: เพิ่ม/ลบ element
 *    - selection-properties.blade.php: แสดง properties ตาม element ที่เลือก
 *    - child-panel-helpers.blade.php: จัดการตัวเลือกย่อย
 *    - skip-logic.blade.php: ระบบข้ามคำถามตามเงื่อนไข
 *    - preview-logic.blade.php: แสดงตัวอย่างก่อนเผยแพร่
 *    - json-logic.blade.php: ดู JSON โครงสร้างแบบสอบถาม
 *    - manage-modal-logic.blade.php: จัดการ modal ตั้งค่า
 */
--}}

@extends('Layouts.HeadLayout')

@section('title', 'จัดการแบบสำรวจ')
<title>ระบบบริหารการจัดการแบบประเมิน</title>

{{-- ===========================================================================================
     ส่วนที่ 1: CSS และ Libraries
     =========================================================================================== --}}
@push('css')
    <link rel="stylesheet" href="{{ asset('css/create-survey.css') }}?v={{ time() }}">
@endpush
<script src="https://unpkg.com/lucide@latest"></script>

{{-- ===========================================================================================
     ส่วนที่ 2: โครงสร้างหน้าจอหลัก
     =========================================================================================== --}}
@section('content')
<div class="flex flex-col h-[calc(100vh-5rem)]">
    {{-- Toolbar / Sub-header - แถบเครื่องมือด้านบน --}}
    @include('Form.partials.toolbar')

    <div class="flex-1 flex overflow-hidden">
        {{-- Left Sidebar: Toolbox - แถบซ้ายสำหรับลากคำถามมาวาง --}}
        @include('Form.partials.toolbox-sidebar')

        {{-- Center Canvas - พื้นที่ตรงกลางวางคำถาม --}}
        @include('Form.partials.canvas')

        {{-- Right Sidebar: Properties - แถบขวาแก้ไขคุณสมบัติ --}}
        @include('Form.partials.properties-sidebar')
    </div>
</div>

{{-- ===========================================================================================
     ส่วนที่ 3: Modals (หน้าต่างป๊อปอัพ)
     =========================================================================================== --}}
@include('Form.partials.modals.manage-survey-modal')  {{-- ตั้งค่าก่อนบันทึก --}}
@include('Form.partials.modals.preview-modal')        {{-- ดูตัวอย่าง --}}
@include('Form.partials.modals.json-modal')           {{-- ดู JSON --}}

{{-- ===========================================================================================
     ส่วนที่ 4: JavaScript Scripts
     ===========================================================================================
     หมายเหตุ: ลำดับการ include สำคัญมาก เพราะบาง script ใช้ function จาก script อื่น
--}}
@include('Form.partials.scripts.survey-state')        {{-- State management - ต้องมาก่อน --}}
@include('Form.partials.scripts.drag-drop')           {{-- ลากวาง --}}
@include('Form.partials.scripts.render-helpers')      {{-- วาด element --}}
@include('Form.partials.scripts.element-operations')  {{-- เพิ่ม/ลบ element --}}
@include('Form.partials.scripts.selection-properties') {{-- แสดง properties --}}
@include('Form.partials.scripts.child-panel-helpers') {{-- ตัวเลือกย่อย --}}
@include('Form.partials.scripts.skip-logic')          {{-- ข้ามคำถาม --}}
@include('Form.partials.scripts.preview-logic')       {{-- ดูตัวอย่าง --}}
@include('Form.partials.scripts.json-logic')          {{-- ดู JSON --}}
@include('Form.partials.scripts.manage-modal-logic')  {{-- จัดการ modal --}}

@endsection
