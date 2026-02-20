{{--
/**
 * ===========================================================================================
 * ไฟล์: _alert_content.blade.php
 * ===========================================================================================
 * คืออะไร: เนื้อหาแสดงผลสำหรับหน้า Alert ตามประเภท (variant)
 * 
 * ทำไมต้องมี: แยกเนื้อหาออกมาเพื่อ reuse ได้ และจัดการหลาย variant ง่าย
 * 
 * มาจากไหน: ถูกเรียกใช้ (include) จาก Alert.blade.php
 * 
 * Variants และความหมาย:
 *    - accept: ส่งแบบสอบถามสำเร็จแล้ว
 *    - role: ผู้ใช้ไม่มีสิทธิ์เข้าถึงแบบสอบถามนี้ (ไม่ตรงบทบาท)
 *    - disabled: แบบสอบถามถูกปิดใช้งานโดยผู้ดูแล
 * 
 * การใช้งาน:
 *    @include('Form.AlertPage._alert_content', ['variant' => 'accept'])
 */
--}}

{{-- ===========================================================================================
     ส่วนที่ 1: กำหนดค่าตาม Variant
     ===========================================================================================
     คืออะไร: ตั้งค่า icon, สี, หัวข้อ, และข้อความตามประเภทที่ส่งมา
     ทำไมต้องมี: ให้หน้าเดียวแสดงได้หลายสถานะ
--}}
@php
    $v = $variant ?? 'accept';
    
    // กรณี: ส่งแบบสอบถามสำเร็จ
    if ($v === 'accept') {
        $icon = 'circle-check-big';      // ไอคอนเครื่องหมายถูก
        $iconClass = 'text-green-500';   // สีเขียว = สำเร็จ
        $title = '✅ส่งแบบประเมินสำเร็จ✅';
        $message = 'ระบบได้รับข้อมูลของคุณเรียบร้อยแล้ว';
    } 
    // กรณี: ไม่มีสิทธิ์เข้าถึง (บทบาทไม่ตรง)
    elseif ($v === 'role') {
        $icon = 'user-lock';             // ไอคอนล็อคผู้ใช้
        $iconClass = 'text-yellow-500';  // สีเหลือง = เตือน
        $title = '🤦‍♂️ท่านไม่มีสิทธิ์เข้าถึงแบบประเมินนี้🤦‍♀️';
        $message = 'หากท่านต้องการเข้าถึงแบบประเมินนี้ กรุณาติดต่อผู้ดูแลระบบ';
    } 
    // กรณี: แบบสอบถามถูกปิดใช้งาน
    elseif ($v === 'disabled') {
        $icon = 'x-circle';              // ไอคอนกากบาท
        $iconClass = 'text-red-500';     // สีแดง = ไม่ได้
        $title = '❌แบบประเมินถูกปิดใช้งานแล้ว❌';
        $message = 'แบบประเมินนี้ถูกปิดใช้งานโดยผู้ดูแลระบบ หากต้องการข้อมูลเพิ่มเติม กรุณาติดต่อผู้ดูแลระบบ';
    }
    // กรณี: ยังไม่ถึงเวลาเปิด
    elseif ($v === 'not_started') {
        $icon = 'clock';
        $iconClass = 'text-blue-500';
        $title = '⏳ยังไม่ถึงเวลาเปิดแบบประเมิน';
        $message = isset($start) && $start ? ('แบบประเมินจะเปิดเมื่อถึงเวลา ' . $start) : 'แบบประเมินนี้ยังไม่เปิด';
    } 
    // กรณี default: ไม่รู้จัก variant
    else {
        $icon = 'info';                  // ไอคอนข้อมูล
        $iconClass = 'text-gray-500';    // สีเทา = ทั่วไป
        $title = '';
        $message = '';
    }
@endphp

{{-- ===========================================================================================
     ส่วนที่ 2: แสดงผล Alert Card
     ===========================================================================================
     คืออะไร: การ์ดแสดงผลลัพธ์ให้ผู้ใช้เห็น
     โครงสร้าง:
        - ไอคอนใหญ่ด้านบน (แสดงสถานะ)
        - หัวข้อ (title)
        - ข้อความอธิบาย (message)
        - ปุ่มกลับหน้าหลัก
--}}
<div class="page">
    <div class="card ">
        {{-- ไอคอนแสดงสถานะ - ใช้ Lucide Icons --}}
        <div class="i-icon">
            <i data-lucide="{{ $icon }}" class="w-20 h-20 {{ $iconClass }}"></i>
        </div>
        
        {{-- หัวข้อแจ้งเตือน --}}
        <h1 class="text1">{{ $title }}</h1>
        
        {{-- ข้อความอธิบายเพิ่มเติม (ถ้ามี) --}}
        @if($message)
            <p>{{ $message }}</p>
        @endif
        
        @if(($variant ?? $v) === 'not_started' && isset($refresh_url) && $refresh_url)
        <button type="button" onclick="location.href='{{ $refresh_url }}'" class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">รีเฟรชหน้า</button>
        @endif
        @php
            $retakeUrl = null;
            $showRetake = false;
            if (($variant ?? $v) === 'accept') {
                $uuid = isset($form) ? $form->Form_uuid : (request()->route('uuid') ?? null);
                $isGuest = !Auth::check();
                $noRoleRestriction = isset($form) ? ($form->roles->count() === 0) : false;
                $isActive = isset($form) ? ((int)$form->Form_status === 1) : false;
                $showRetake = $isGuest && $uuid && $noRoleRestriction && $isActive;
                if ($showRetake) {
                    $retakeUrl = route('Form.take', $uuid);
                }
            }
        @endphp
        @if($showRetake && $retakeUrl)
        <button type="button" onclick="location.href='{{ $retakeUrl }}'" class="text-white bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">ทำอีกครั้ง</button>
        @endif
        <button type="button" onclick="location.href='{{ route('overview') }}'" class="text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm px-5 py-2.5 text-center me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">กลับสู่หน้าหลัก</button>
    </div>
</div>

{{-- สร้าง Lucide Icons - ต้องเรียกหลัง DOM โหลดเสร็จ --}}
<script>
    if (typeof window.recreateLucide === 'function') window.recreateLucide();
</script>
