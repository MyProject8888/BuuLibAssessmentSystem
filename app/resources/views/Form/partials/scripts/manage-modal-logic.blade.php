<script>
    // Manage Survey Modal Logic
    const manageSurveyModal = document.getElementById('manageSurveyModal');
    const closeManageModal = document.getElementById('closeManageModal');
    const confirmSaveBtn = document.getElementById('confirmSaveBtn');
    const copyLinkBtn = document.getElementById('copyLinkBtn');
    const surveyLink = document.getElementById('surveyLink');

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

    // Copy Link
    if (copyLinkBtn) {
        copyLinkBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(surveyLink.value);
                const originalText = copyLinkBtn.textContent;
                copyLinkBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyLinkBtn.textContent = originalText, 1500);
            } catch (err) {
                surveyLink.select();
                document.execCommand('copy');
                const originalText = copyLinkBtn.textContent;
                copyLinkBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyLinkBtn.textContent = originalText, 1500);
            }
        });
    }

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
        const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value : '';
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
        const hidden = document.getElementById('surveyHidden') ? document.getElementById('surveyHidden').checked : false;
        const course = document.getElementById('surveyCourse') ? (document.getElementById('surveyCourse').value || '').trim() : null;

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
    (function () {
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
                    try { text = await res.text(); } catch (e) { text = res.statusText }
                }
                console.error('Save failed', res.status, text);
                alert('เกิดข้อผิดพลาดในการบันทึก (เซิร์ฟเวอร์ตอบ: ' + res.status + ')\n' + text);
                return;
            }

            let data = {};
            try { data = await res.json(); } catch (err) { }

            alert('บันทึกแบบสอบถามเรียบร้อยแล้ว! ID: ' + (data.id || 'n/a'));
            if (data.id) surveyLink.value = window.location.origin + '/survey/' + data.id;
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
