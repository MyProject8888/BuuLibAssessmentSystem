{{--
/**
 * ===========================================================================================
 * ไฟล์: Alert.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าแสดงข้อความแจ้งเตือนหลังทำแบบสอบถาม
 * 
 * ทำไมต้องมี: ใช้แสดงสถานะต่างๆ หลังทำแบบสอบถาม:
 *              - accept: ส่งสำเร็จ
 *              - role: ไม่มีสิทธิ์เข้าถึง
 *              - disabled: แบบสอบถามถูกปิด
 * 
 * มาจากไหน: redirect มาจาก FormController หลัง submit แบบสอบถาม
 * 
 * ตัวแปร $variant:
 *    - 'accept': สีเขียว, ส่งสำเร็จ
 *    - 'role': สีเหลือง, ไม่มีสิทธิ์
 *    - 'disabled': สีแดง, แบบสอบถามถูกปิด
 */
--}}

@extends('Layouts.HeadLayout')

@section('title', 'ทำแบบประเมินสำเร็จ')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/accept-survey.css') }}?v={{ time() }}">
@endpush

<script src="https://unpkg.com/lucide@latest"></script>
@section('content')
    <title>ทำแบบประเมินสำเร็จ</title>
    @include('Form.AlertPage._alert_content', ['variant' => $variant ?? 'accept'])
@endsection
