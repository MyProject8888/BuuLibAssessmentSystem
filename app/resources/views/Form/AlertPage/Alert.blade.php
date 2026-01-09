{{--
/**
 * ===========================================================================================
 * ไฟล์: Alert.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าแสดงผลหลังทำแบบสอบถามเสร็จ หรือเมื่อเข้าไม่ได้
 * 
 * ทำไมต้องมี: แจ้งผู้ใช้ว่าเกิดอะไรขึ้น เช่น
 *              - ส่งแบบสอบถามสำเร็จ
 *              - ไม่มีสิทธิ์เข้าถึง
 *              - แบบสอบถามถูกปิดใช้งาน
 * 
 * มาจากไหน: Controller redirect มาที่นี่พร้อมส่ง variant ระบุประเภท
 *            Route: /Form/{uuid}/accept, /Form/{uuid}/role, /Form/{uuid}/disabled
 * 
 * ส่วนประกอบ:
 *    - _alert_content.blade.php: เนื้อหาแสดงผลตาม variant
 * 
 * Variants ที่รองรับ:
 *    - accept: ส่งสำเร็จ (ไอคอนสีเขียว)
 *    - role: ไม่มีสิทธิ์ (ไอคอนสีเหลือง)
 *    - disabled: ถูกปิดใช้งาน (ไอคอนสีแดง)
 */
--}}

@extends('Layouts.HeadLayout')

@section('title', 'ทำแบบประเมินสำเร็จ')

{{-- โหลด CSS สำหรับหน้า Alert - จัดรูปแบบการแสดงผล --}}
@push('css')
    <link rel="stylesheet" href="{{ asset('css/accept-survey.css') }}?v={{ time() }}">
@endpush

{{-- Lucide Icons - ใช้แสดงไอคอนสถานะ --}}
<script src="https://unpkg.com/lucide@latest"></script>

@section('content')
    <title>ทำแบบประเมินสำเร็จ</title>
    {{-- 
        รวมเนื้อหา Alert ตาม variant ที่ส่งมา
        - $variant มาจาก Controller
        - ถ้าไม่มีจะใช้ 'accept' เป็น default
    --}}
    @include('Form.AlertPage._alert_content', ['variant' => $variant ?? 'accept'])
@endsection
