{{--
/**
 * ===========================================================================================
 * ไฟล์: manage-modal-logic.blade.php
 * ===========================================================================================
 * คืออะไร: จัดการ Modal บันทึกแบบสอบถาม และส่งข้อมูลไปยัง Server
 * 
 * ทำไมต้องมี: เป็นจุดรวมสำหรับ:
 *              - ตรวจสอบความถูกต้องก่อนบันทึก (validation)
 *              - รวบรวมการตั้งค่า (วันที่, limit, role, hidden)
 *              - ส่งข้อมูลไป API /save-survey หรือ /Form/{uuid}/update
 * 
 * มาจากไหน: เปิดจากปุ่ม "บันทึก" ใน toolbar.blade.php
 * 
 * ฟังก์ชันหลัก:
 *    - getSurveyPayload(): รวบรวมข้อมูลทั้งหมดเป็น object
 *    - submitSurvey(status): ส่งข้อมูลไป server (active/draft)
 *    - syncVisibility(): แสดง/ซ่อน course input ตาม hidden toggle
 * 
 * การ Validation:
 *    - ต้องมีชื่อแบบสอบถาม (ไม่เกิน 50 ตัวอักษร)
 *    - ต้องมีคำถามอย่างน้อย 1 ข้อ
 *    - คำถามทุกข้อต้องมี label
 * 
 * Endpoints:
 *    - POST /save-survey: สร้างใหม่
 *    - POST /Form/{uuid}/update: แก้ไขที่มีอยู่
 */
--}}

<script>
// ===========================================================================================
// ส่วนที่ 1: ประกาศตัวแปร DOM Elements
// ===========================================================================================
const manageSurveyModal = document.getElementById('manageSurveyModal');
const closeManageModal = document.getElementById('closeManageModal');
const confirmSaveBtn = document.getElementById('confirmSaveBtn');
// copy link UI removed: no surveyLink or copy button present

// Open modal on Save button click
document.getElementById('saveBtn').addEventListener('click', () => {
    manageSurveyModal.classList.remove('hidden');
    manageSurveyModal.classList.add('flex');
});

// Close modal
if (closeManageModal) {
    closeManageModal.addEventListener('click', () => {
        manageSurveyModal.classList.add('hidden');
        manageSurveyModal.classList.remove('flex');
    });
}

// copy link functionality removed — no-op

// Shared submit logic used by both Save and Save-as-Draft
const getSurveyPayload = (desc, title) => {
    // Client-side validations
    const maxTitle = 50;
    if (!title) {
        alert('กรุณาใส่ชื่อแบบประเมิน');
        return null;
    }
    if (title.length > maxTitle) {
        alert(`ชื่อต้องไม่เกิน ${maxTitle} ตัวอักษร`);
        return null;
    }

    // Walk elements/pages to ensure at least one labeled question
    let totalQuestions = 0;
    let unlabeled = 0;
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

    // Collect additional settings
    const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value :
        '';
    const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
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
        course
    };
};

// Toggle course input visibility when hidden toggle changes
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

const submitSurvey = async (status) => {
    const title = (document.getElementById('surveyTitle').value || '').trim();
    const desc = (document.getElementById('surveyDesc').value || '').trim();
    const payload = getSurveyPayload(desc, title);
    if (!payload) return;
    payload.status = status;

    try {
        // If editing an existing form (server provided `formModel`), call the update endpoint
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

        alert('บันทึกแบบสอบถามเรียบร้อยแล้ว! ID: ' + (data.id || 'n/a'));
        window.location.href = "{{ route('Form.list') }}";

    } catch (e) {
        console.error(e);
        alert('เกิดข้อผิดพลาดในการบันทึก (ไม่สามารถเชื่อมต่อไปยังเซิร์ฟเวอร์ได้)');
    }
};

// Wire both buttons: Save -> active, Draft -> draft
const confirmDraftBtn = document.getElementById('confirmDraftBtn');
if (confirmSaveBtn) {
    confirmSaveBtn.addEventListener('click', () => submitSurvey('active'));
}
if (confirmDraftBtn) {
    confirmDraftBtn.addEventListener('click', () => submitSurvey('draft'));
}
</script>