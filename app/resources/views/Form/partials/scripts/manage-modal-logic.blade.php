{{--
/**
 * ===========================================================================================
 * ไฟล์: manage-modal-logic.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์จัดการ modal บันทึกแบบสอบถาม
 *
 * ทำไมต้องมี: ควบคุมการบันทึกแบบสอบถามไปยังเซิร์ฟเวอร์
 *            รองรับทั้งสร้างใหม่และแก้ไขที่มีอยู่
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ manage-survey-modal.blade.php (UI)
 *
 * ฟังก์ชันหลัก:
 *    - getSurveyPayload(): สร้าง payload สำหรับส่ง API
 *    - submitSurvey(status): ส่งข้อมูลไป server
 *
 * การ validate:
 *    - ต้องมีชื่อแบบสอบถาม
 *    - ชื่อไม่เกิน 50 ตัวอักษร
 *    - ต้องมีคำถามอย่างน้อย 1 ข้อ
 *    - ทุกคำถามต้องมี label
 *
 * Status ที่รองรับ:
 *    - 'active': เผยแพร่ทันที
 *    - 'draft': บันทึกเป็นร่าง
 */
--}}
<script>
/*
 * ===========================================================================================
 * ส่วนที่ 1: ตัวแปรและ Element References
 * ===========================================================================================
 */
const manageSurveyModal = document.getElementById('manageSurveyModal');
const closeManageModal = document.getElementById('closeManageModal');
const confirmSaveBtn = document.getElementById('confirmSaveBtn');

(function() {
    const ids = ['surveyStartDate', 'surveyEndDate', 'surveyLimit', 'surveyRole', 'surveyHidden', 'surveyCourse'];
    const mark = () => { if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty(); };
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', mark);
        el.addEventListener('change', mark);
    });
})();

/*
 * ===========================================================================================
 * ส่วนที่ 2: Event Listeners - เปิด/ปิด Modal
 * ===========================================================================================
 */

// เปิด modal เมื่อกดปุ่มบันทึก
document.getElementById('saveBtn').addEventListener('click', () => {
    manageSurveyModal.classList.remove('hidden');
    manageSurveyModal.classList.add('flex');
});

// ปิด modal
if (closeManageModal) {
    closeManageModal.addEventListener('click', () => {
        manageSurveyModal.classList.add('hidden');
        manageSurveyModal.classList.remove('flex');
    });
}

/*
 * ===========================================================================================
 * ส่วนที่ 3: getSurveyPayload - สร้าง payload สำหรับส่ง API
 * ===========================================================================================
 * คืออะไร: รวบรวมข้อมูลและ validate ก่อนส่ง
 * ทำไม: ป้องกันการส่งข้อมูลไม่ครบถ้วน
 * คืนค่า: object payload หรือ null ถ้า validate ไม่ผ่าน
 */
const getSurveyPayload = (desc, title) => {
    /*
     * Validation ชื่อแบบสอบถาม:
     * - ต้องมีชื่อ
     * - ไม่เกิน 50 ตัวอักษร
     */
    const maxTitle = 50;
    if (!title) {
        alert('กรุณาใส่ชื่อแบบประเมิน');
        return null;
    }
    if (title.length > maxTitle) {
        alert(`ชื่อต้องไม่เกิน ${maxTitle} ตัวอักษร`);
        return null;
    }

    /*
     * Validation คำถาม:
     * - ต้องมีคำถามอย่างน้อย 1 ข้อ
     * - ทุกคำถามต้องมี label
     *
     * walk(): เดินตามโครงสร้างเพื่อนับคำถาม (รวม panel)
     */
    let totalQuestions = 0;  // จำนวนคำถามทั้งหมด
    let unlabeled = 0;       // จำนวนคำถามที่ไม่มีชื่อ
    const walk = (els) => {
        if (!els || !Array.isArray(els)) return;
        els.forEach(el => {
            if (!el || typeof el !== 'object') return;
            const type = el.type || el.Type || '';
            const isHeading = el.isHeading || el.is_heading || false;
            const displayOnly = el.displayOnly || el.display_only || false;
            if (type === 'paneldynamic') {
                const tpl = el.templateElements || el.template_elements || [];
                walk(tpl);
                return;
            }
            if (isHeading || displayOnly) return;
            totalQuestions++;
            const label = (el.label || el.Label || '').toString().trim();
            if (!label) unlabeled++;
        });
    };
    if (state.pages && state.pages.length) {
        state.pages.forEach(p => walk(p.elements || []));
    } else {
        walk(state.elements || []);
    }
    if (totalQuestions < 1) {
        alert('ต้องมีคำถามอย่างน้อย 1 ข้อ');
        return null;
    }
    if (unlabeled > 0) {
        alert(`พบคำถามที่ยังไม่มีชื่อ ${unlabeled} ข้อ`);
        return null;
    }

    /*
     * รวบรวมการตั้งค่าเพิ่มเติม:
     * - วันเริ่ม/สิ้นสุด: แปลงเป็น ISO format พร้อม timezone offset
     * - จำนวนจำกัดผู้ตอบ
     * - role: จำกัดตามบทบาท
     * - hidden: ซ่อนจากหน้า list
     * - course: รหัสวิชา (สำหรับ hidden)
     */
    const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value :
        '';
    const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
    
    // แปลงเป็น ISO format พร้อม timezone offset
    const toIsoWithOffset = (localStr) => {
        if (!localStr) return null;
        const withSeconds = localStr.length === 16 ? localStr + ':00' : localStr;
        const offsetMin = -new Date().getTimezoneOffset();
        const sign = offsetMin >= 0 ? '+' : '-';
        const absMin = Math.abs(offsetMin);
        const hh = String(Math.floor(absMin / 60)).padStart(2, '0');
        const mm = String(absMin % 60).padStart(2, '0');
        return withSeconds + sign + hh + ':' + mm;
    };

    const startDate = rawStart ? toIsoWithOffset(rawStart) : new Date().toISOString();
    const endDate = rawEnd ? toIsoWithOffset(rawEnd) : null;
    const limit = document.getElementById('surveyLimit') ? document.getElementById('surveyLimit').value : 0;
    const role = document.getElementById('surveyRole') ? document.getElementById('surveyRole').value : null;
    const hidden = document.getElementById('surveyHidden') ? document.getElementById('surveyHidden').checked :
    false;
    const course = document.getElementById('surveyCourse') ? (document.getElementById('surveyCourse').value || '')
        .trim() : null;
    
    let theme = null;
    try {
        if (typeof window.getCurrentTheme === 'function') {
            const t = window.getCurrentTheme();
            const normalize = (s) => {
                if (!s) return null;
                let x = String(s).trim();
                if (!x.startsWith('#')) x = '#' + x;
                if (x.length === 4) x = '#' + x[1] + x[1] + x[2] + x[2] + x[3] + x[3];
                return x.toUpperCase();
            };
            theme = {
                primary: normalize(t.primary || '#1F60E3'),
                secondary: normalize(t.secondary || '#FFFFFF'),
                third: normalize(t.third || '#FFBB00'),
                bgSoft: normalize(t.bgSoft || '#EEEEEE'),
                headImageUrl: (t.headImageUrl || '').trim() || null,
            };
        }
    } catch (e) {}

    return {
        title,
        description: desc,
        pages: state.pages || undefined,
        elements: state.elements,
        startDate,
        endDate,
        limit,
        role,
        hidden,
        course,
        theme
    };
};

/*
 * ===========================================================================================
 * ส่วนที่ 4: Toggle Course Input - แสดง/ซ่อนช่องรหัสวิชา
 * ===========================================================================================
 * คืออะไร: เมื่อเปิด hidden mode จะแสดงช่องใส่รหัสวิชา
 * ทำไม: ต้องระบุรหัสวิชาเพื่อจำกัดการเข้าถึง
 */
(function() {
    const hiddenEl = document.getElementById('surveyHidden');
    const courseContainer = document.getElementById('surveyCourseContainer');
    const courseInput = document.getElementById('surveyCourse');
    if (!hiddenEl || !courseContainer) return;
    const syncVisibility = () => {
        if (hiddenEl.checked) {
            courseContainer.classList.remove('hidden');
            courseContainer.classList.add('block');
            if (courseInput) courseInput.focus();
        } else {
            courseContainer.classList.add('hidden');
            courseContainer.classList.remove('block');
        }
    };
    // initial state
    syncVisibility();
    hiddenEl.addEventListener('change', syncVisibility);
})();

/*
 * ===========================================================================================
 * ส่วนที่ 5: submitSurvey - ส่งข้อมูลไป server
 * ===========================================================================================
 * คืออะไร: ส่ง payload ไป API endpoint
 * พารามิเตอร์: status - 'active' หรือ 'draft'
 *
 * การทำงาน:
 *    1. สร้าง payload โดย getSurveyPayload()
 *    2. ตรวจสอบว่าเป็นการสร้างใหม่หรือแก้ไข
 *    3. ส่ง POST request
 *    4. ถ้าสำเร็จ: ไปหน้า list
 */
const submitSurvey = async (status) => {
    const title = (document.getElementById('surveyTitle').value || '').trim();
    const desc = (document.getElementById('surveyDesc').value || '').trim();
    const payload = getSurveyPayload(desc, title);
    if (!payload) return;
    payload.status = status;

    // เรียกใช้ loading
    if (typeof window.showLoading === 'function') window.showLoading();

    try {
        /*
         * ตรวจว่าเป็นการสร้างใหม่หรือแก้ไข:
         * - สร้างใหม่: POST /save-survey
         * - แก้ไข: POST /Form/{uuid}/update
         */
        let endpoint = '/save-survey';
        try {
            const fm = {!! isset($formModel) ? json_encode($formModel, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};
            if (fm && fm.Form_uuid) {
                endpoint = '/Form/' + fm.Form_uuid + '/update';
            }
        } catch (e) {}

        const res = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).content || ''
            },
            body: JSON.stringify(payload)
        });

        if (!res.ok) {
            if (typeof window.hideLoading === 'function') window.hideLoading();
            let text = '';
            try {
                const j = await res.json();
                text = j.message || JSON.stringify(j);
            } catch (err) {
                try {
                    text = await res.text();
                } catch (e) {
                    text = res.statusText
                }
            }
            console.error('Save failed', res.status, text);
            alert('เกิดข้อผิดพลาดในการบันทึก (เซิร์ฟเวอร์ตอบ: ' + res.status + ')\n' + text);
            return;
        }

        let data = {};
        try {
            data = await res.json();
        } catch (err) {}

        if (typeof window.hideLoading === 'function') window.hideLoading();
        // alert('บันทึกแบบสอบถามเรียบร้อยแล้ว! ID: ' + (data.id || 'n/a'));
        if (typeof window.resetSurveyDirty === 'function') window.resetSurveyDirty();
        window.location.href = "{{ route('Form.list') }}";

    } catch (e) {
        if (typeof window.hideLoading === 'function') window.hideLoading();
        console.error(e);
        alert('เกิดข้อผิดพลาดในการบันทึก (ไม่สามารถเชื่อมต่อไปยังเซิร์ฟเวอร์ได้)');
    }
};

/*
 * ===========================================================================================
 * ส่วนที่ 6: Wire Buttons - ผูกปุ่มบันทึก/ร่าง
 * ===========================================================================================
 */
const confirmDraftBtn = document.getElementById('confirmDraftBtn');
if (confirmSaveBtn) {
    confirmSaveBtn.addEventListener('click', () => submitSurvey('active'));
}
if (confirmDraftBtn) {
    confirmDraftBtn.addEventListener('click', () => submitSurvey('draft'));
}
</script>
