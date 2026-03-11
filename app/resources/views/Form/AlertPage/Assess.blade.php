{{-- 
    ไฟล์: Assess.blade.php
    คืออะไร: หน้าแสดงข้อความ/สถานะรูปแบบ Alert แบบเต็มจอ ด้วยคอมโพเนนต์ <x-flowbitealert>
    ทำไม: ใช้แจ้งผู้ใช้ในกรณีเฉพาะ เช่น ปฏิเสธการเข้าถึงจากระบบภายนอก, ข้อผิดพลาดเฉพาะกิจ
    พารามิเตอร์ที่รับ:
      - $type: ประเภท alert เช่น danger, warning, info, success
      - $title: หัวข้อข้อความ
      - $message: เนื้อหาข้อความ
      - $action: ปุ่มการกระทำ { text, url } (ถ้ามี)
--}}
@extends('Layouts.HeadLayout')

@section('content')
    <div class="fixed inset-0 flex items-center justify-center px-6">
        <div class="w-full max-w-xl">
            <x-flowbitealert :type="$type ?? 'danger'" :title="$title ?? null" :message="$message ?? null" :action="$action ?? null" />
        </div>
    </div>
@endsection
