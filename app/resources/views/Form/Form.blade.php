{{--
/**
 * ===========================================================================================
 * ไฟล์: Form.blade.php
 * ===========================================================================================
 * คืออะไร: หน้าสำหรับผู้ตอบแบบประเมิน (Public Survey Page)
 * 
 * ทำไมต้องมี: เป็นหน้าที่ผู้ใช้ทั่วไปเข้ามาตอบแบบสอบถาม
 *              แตกต่างจาก Create-survey ที่ใช้สำหรับสร้าง/แก้ไข
 * 
 * มาจากไหน: เมื่อผู้ตอบกดเข้ามาจากลิงก์แบบสอบถาม
 *            Route: /Form/{uuid}
 * 
 * ส่วนประกอบหลัก:
 *    1. CSS Styles - จัดรูปแบบ form elements (radio, checkbox, slider ฯลฯ)
 *    2. _preview.blade.php - แสดงแบบฟอร์มจริงให้ผู้ตอบ
 * 
 * หมายเหตุ: ใช้ Layout แบบ HeadLayout เพราะไม่ต้องแสดง menu bar
 */
--}}

@extends('Layouts.HeadLayout')

@section('title', 'แบบประเมิน')
<title>ทำแบบประเมิน</title>

{{-- ===========================================================================================
     ส่วนที่ 1: CSS Styles
     ===========================================================================================
     คืออะไร: กำหนดรูปแบบการแสดงผลสำหรับ form elements ต่างๆ
     ทำไมต้องมี: ให้ฟอร์มสวยงาม ใช้งานง่ายสำหรับผู้ตอบ
--}}
@push('css')
<style>
{{-- Container หลักของฟอร์ม - จำกัดความสูงไม่ให้เกินหน้าจอ --}}
.Form {
    max-height: calc(100vh - 5rem);
    max-height: calc(100dvh - 5rem);
    overflow-y: auto;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
}

/* Ensure the centered wrapper and the survey card use full available height
   so the internal .p-8 area can scroll while header/footer remain visible. */




{{-- ดอกจันสีแดง แสดงว่าคำถามนี้ต้องตอบ (บังคับ) --}}
.required-asterisk {
    color: #ef4444;
    margin-left: 4px;
}

{{-- ===========================================================================================
     ส่วนที่ 2: Styles สำหรับ Input ทั่วไป
     =========================================================================================== --}}
.form-control {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
}

{{-- Focus state - ไฮไลท์เมื่อกำลังพิมพ์ --}}
.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

{{-- ===========================================================================================
     ส่วนที่ 3: Styles สำหรับ Radio และ Checkbox
     =========================================================================================== --}}
.radio-option,
.checkbox-option {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem;
    cursor: pointer;
    border-radius: 0.5rem;
    transition: background-color 0.2s;
}

.radio-option span,
.checkbox-option span {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
}

{{-- Hover effect - เปลี่ยนสีพื้นหลังเมื่อเอาเมาส์ชี้ --}}
.radio-option:hover,
.checkbox-option:hover {
    background-color: #f9fafb;
}

{{-- Radio button วงกลม --}}
.radio-circle {
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 50%;
    border: 2px solid #d1d5db;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

{{-- Radio เมื่อถูกเลือก - แสดงจุดสีน้ำเงินตรงกลาง --}}
.radio-circle.checked {
    border-color: #3b82f6;
}

.radio-circle.checked::after {
    content: '';
    width: 0.625rem;
    height: 0.625rem;
    border-radius: 50%;
    background-color: #3b82f6;
}

{{-- Checkbox สี่เหลี่ยม --}}
.checkbox-square {
    width: 1.25rem;
    height: 1.25rem;
    border-radius: 0.25rem;
    border: 2px solid #d1d5db;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 0.125rem;
}

{{-- Checkbox เมื่อถูกเลือก - แสดงเครื่องหมายถูก --}}
.checkbox-square.checked {
    background-color: #3b82f6;
    border-color: #3b82f6;
}

.checkbox-square.checked::after {
    content: '✓';
    color: white;
    font-size: 0.75rem;
    font-weight: bold;
}

{{-- ===========================================================================================
     ส่วนที่ 4: Styles สำหรับ Rating (ปุ่มให้คะแนน 1-5)
     =========================================================================================== --}}
.rating-button {
    border-radius: 50%;
    border: 2px solid #d1d5db;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    min-width: 2.5rem;
    min-height: 2.5rem;
}

{{-- Hover - เมื่อเอาเมาส์ชี้ --}}
.rating-button:hover {
    border-color: #3b82f6;
    background-color: #eff6ff;
}

{{-- Selected - เมื่อถูกเลือก --}}
.rating-button.selected {
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

{{-- ===========================================================================================
     ส่วนที่ 5: Styles สำหรับ Slider (แถบเลื่อน)
     =========================================================================================== --}}
.slider-container {
    width: 100%;
    padding: 1rem 0;
}

.slider-input {
    width: 100%;
    height: 0.5rem;
    background: #e5e7eb;
    border-radius: 9999px;
    outline: none;
    -webkit-appearance: none;
}

{{-- ปุ่มเลื่อนสำหรับ Chrome/Safari --}}
.slider-input::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    background: #3b82f6;
    cursor: pointer;
    border: 2px solid white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

{{-- ปุ่มเลื่อนสำหรับ Firefox --}}
.slider-input::-moz-range-thumb {
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    background: #3b82f6;
    cursor: pointer;
    border: 2px solid white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

{{-- ===========================================================================================
     ส่วนที่ 6: Styles สำหรับ File Upload
     =========================================================================================== --}}
.file-upload-area {
    border: 2px dashed #d1d5db;
    border-radius: 0.5rem;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
}

.file-upload-area:hover {
    border-color: #3b82f6;
    background-color: #f9fafb;
}

{{-- ===========================================================================================
     ส่วนที่ 7: Styles สำหรับ Image Picker (เลือกรูปภาพ)
     =========================================================================================== --}}
{{-- Note: ไม่ใช้ .image-picker-grid แล้ว เพราะใช้ Tailwind grid classes แทน --}}

.image-option {
    position: relative;
    border: 3px solid transparent;
    border-radius: 0.5rem;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.2s;
    {{-- ไม่กำหนด aspect-ratio ที่นี่ เพื่อให้ใช้ค่าจาก Tailwind หรือ inline style --}}
}

{{-- Hover - เมื่อเอาเมาส์ชี้ --}}
.image-option:hover {
    border-color: #93c5fd;
}

{{-- Selected - เมื่อถูกเลือก --}}
.image-option.selected {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}

.image-option img {
    width: 100%;
    height: 100%;
    {{-- ไม่กำหนด object-fit ที่นี่ เพื่อให้ใช้ค่าจาก Tailwind class --}}
}

{{-- ===========================================================================================
     ส่วนที่ 8: Styles สำหรับ Ranking (ลำดับความสำคัญ)
     =========================================================================================== --}}
.ranking-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    background-color: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: move;
    transition: all 0.2s;
}

.ranking-item:hover {
    background-color: #f3f4f6;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

{{-- สถานะกำลังลาก --}}
.ranking-item.dragging {
    opacity: 0.5;
}
</style>
@endpush

{{-- ===========================================================================================
     ส่วนที่ 9: Content หลัก
     ===========================================================================================
     คืออะไร: แสดงฟอร์มจริงให้ผู้ตอบกรอก
     มาจากไหน: include จาก _preview.blade.php ซึ่งมี logic การแสดงคำถามแต่ละหน้า
--}}
@section('content')
<div id="surveyScope" style="background-color: var(--bg-soft); min-height: calc(100vh - 5rem);">
    @include('Form._preview')
</div>
@endsection

@push('scripts')
<script>
(function(){
    try {
        const serverSurvey = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
        const theme = serverSurvey && serverSurvey.theme ? serverSurvey.theme : null;
        const target = document.getElementById('surveyScope') || document.documentElement;
        const normalize = (s) => {
            if (!s) return null;
            let x = String(s).trim();
            if (!x.startsWith('#')) x = '#' + x;
            if (x.length === 4) x = '#' + x[1] + x[1] + x[2] + x[2] + x[3] + x[3];
            return x.toUpperCase();
        };
        const hexToRgb = (hex) => {
            const h = normalize(hex);
            if (!h || h.length !== 7) return { r: 0, g: 0, b: 0 };
            return {
                r: parseInt(h.slice(1,3), 16),
                g: parseInt(h.slice(3,5), 16),
                b: parseInt(h.slice(5,7), 16),
            };
        };
        const onColorFor = (bgHex) => {
            const { r, g, b } = hexToRgb(bgHex);
            const yiq = (r * 299 + g * 587 + b * 114) / 1000;
            return yiq >= 160 ? '#000000' : '#FFFFFF';
        };
        if (theme){
            const p = theme.primary ? normalize(theme.primary) : null;
            const s = theme.secondary ? normalize(theme.secondary) : null;
            const th = theme.third ? normalize(theme.third) : null;
            const bg = theme.bgSoft ? normalize(theme.bgSoft) : null;
            if (p) target.style.setProperty('--color-primary', p);
            if (s) target.style.setProperty('--color-secondary', s);
            if (th) target.style.setProperty('--color-third', th);
            if (bg) target.style.setProperty('--bg-soft', bg);
            target.style.setProperty('--on-primary', onColorFor(p || '#1F60E3'));
            target.style.setProperty('--on-third', onColorFor(th || '#FFBB00'));
        }
    } catch (e) {}
    const formUuid = '{{ isset($formModel) ? ($formModel->Form_uuid) : '' }}';
    if (!formUuid) return;
    async function check() {
        try {
            const res = await fetch(`/Form/${formUuid}/status`, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (!res.ok) return;
            const data = await res.json();
            if (data.status !== 'active') {
                if (data.reason === 'not_started') return;
                window.location.href = `/Form/${formUuid}/accept`;
            }
        } catch (e) {}
    }
    document.addEventListener('visibilitychange', function(){
        if (!document.hidden) check();
    });
    check();
    setInterval(check, 5000);
})();
</script>
@endpush
