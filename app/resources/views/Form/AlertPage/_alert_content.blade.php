{{--
/**
 * ===========================================================================================
 * ไฟล์: _alert_content.blade.php
 * ===========================================================================================
 * คืออะไร: ส่วนเนื้อหาของหน้าแจ้งเตือน
 * 
 * ทำไมต้องมี: แยกส่วนเนื้อหาออกเป็น partial เพื่อใช้ซ้ำได้
 * 
 * มาจากไหน: include จาก Alert.blade.php
 * 
 * ตัวแปร $variant (ค่าเริ่มต้น 'accept'):
 *    - 'accept': ไอคอนเครื่องหมายถูกสีเขียว + ข้อความ "ส่งสำเร็จ"
 *    - 'role': ไอคอนล็อคสีเหลือง + ข้อความ "ไม่มีสิทธิ์"
 *    - 'disabled': ไอคอน X สีแดง + ข้อความ "แบบสอบถามถูกปิด"
 * 
 * โครงสร้าง:
 *    - กำหนดไอคอน, สี, ชื่อเรื่อง, ข้อความ ตาม variant
 *    - แสดงการ์ดพร้อมปุ่มกลับหน้าหลัก
 */
--}}

@php
    $v = $variant ?? 'accept';
    if ($v === 'accept') {
        $icon = 'circle-check-big';
        $iconClass = 'text-green-500';
        $title = '✅ส่งแบบประเมินสำเร็จ✅';
        $message = 'ระบบได้รับข้อมูลของคุณเรียบร้อยแล้ว';
    } elseif ($v === 'role') {
        $icon = 'user-lock';
        $iconClass = 'text-yellow-500';
        $title = '🤦‍♂️ท่านไม่มีสิทธิ์เข้าถึงแบบประเมินนี้🤦‍♀️';
        $message = 'หากท่านต้องการเข้าถึงแบบประเมินนี้ กรุณาติดต่อผู้ดูแลระบบ';
    } elseif ($v === 'disabled') {
        $icon = 'x-circle';
        $iconClass = 'text-red-500';
        $title = '❌แบบประเมินถูกปิดใช้งานแล้ว❌';
        $message = 'แบบประเมินนี้ถูกปิดใช้งานโดยผู้ดูแลระบบ หากต้องการข้อมูลเพิ่มเติม กรุณาติดต่อผู้ดูแลระบบ';
    } else {
        $icon = 'info';
        $iconClass = 'text-gray-500';
        $title = '';
        $message = '';
    }
@endphp

<div class="page">
    <div class="card ">
        <div class="i-icon">
            <i data-lucide="{{ $icon }}" class="w-20 h-20 {{ $iconClass }}"></i>
        </div>
        <h1 class="text1">{{ $title }}</h1>
        @if($message)
            <p>{{ $message }}</p>
        @endif
        <button type="button" onclick="location.href='{{ route('overview') }}'" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">กลับสู่หน้าหลัก</button>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
