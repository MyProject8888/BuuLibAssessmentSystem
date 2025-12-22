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

    // Confirm Save (inside modal)
    if (confirmSaveBtn) {
        confirmSaveBtn.addEventListener('click', async () => {
            const title = (document.getElementById('surveyTitle').value || '').trim();
            const desc = (document.getElementById('surveyDesc').value || '').trim();

            // Client-side validations
            const maxTitle = 50;
            if (!title) {
                alert('กรุณาใส่ชื่อแบบประเมิน');
                return;
            }
            if (title.length > maxTitle) {
                alert(`ชื่อต้องไม่เกิน ${maxTitle} ตัวอักษร`);
                return;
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
                return;
            }
            if (unlabeled > 0) {
                alert(`พบคำถามที่ยังไม่มีชื่อ ${unlabeled} ข้อ`);
                return;
            }

            // Collect additional settings
            // If start date is not specified, use current time (start immediately).
            // If end date is not specified, send null to indicate indefinite/open-ended.
            const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value : '';
            const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
            // Convert a `datetime-local` value (e.g. "2025-12-22T10:00") to an
            // ISO timestamp that includes the local timezone offset (e.g. "+07:00").
            // This prevents sending a UTC ISO (toISOString) which shifts the hour.
            const toIsoWithOffset = (localStr) => {
                if (!localStr) return null;
                // Ensure seconds are present
                const withSeconds = localStr.length === 16 ? localStr + ':00' : localStr;
                const offsetMin = -new Date().getTimezoneOffset(); // minutes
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
            const status = document.getElementById('surveyStatus') ? (document.getElementById('surveyStatus').checked ? 'active' : 'draft') : 'draft';
            const hidden = document.getElementById('surveyHidden') ? document.getElementById('surveyHidden').checked : false;

            try {
                const res = await fetch('/save-survey', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).content || ''
                    },
                    body: JSON.stringify({
                        title,
                        description: desc,
                        pages: state.pages || undefined,
                        elements: state.elements,
                        // Send additional settings
                        startDate,
                        endDate,
                        limit,
                        role,
                        status,
                        hidden
                    })
                });

                // If server returned non-2xx, try to extract useful message
                if (!res.ok) {
                    let text = '';
                    try {
                        // try JSON first
                        const j = await res.json();
                        text = j.message || JSON.stringify(j);
                    } catch (err) {
                        try { text = await res.text(); } catch (e) { text = res.statusText }
                    }
                    console.error('Save failed', res.status, text);
                    alert('เกิดข้อผิดพลาดในการบันทึก (เซิร์ฟเวอร์ตอบ: ' + res.status + ')\n' + text);
                    return;
                }

                // parse successful JSON response
                let data = {};
                try { data = await res.json(); } catch (err) { /* ignore parse errors */ }

                alert('บันทึกแบบสอบถามเรียบร้อยแล้ว! ID: ' + (data.id || 'n/a'));

                // Update link with real ID if available
                if (data.id) {
                    surveyLink.value = window.location.origin + '/survey/' + data.id;
                }

                // Redirect to list page after successful save
                window.location.href = "{{ route('Form.list') }}";

            } catch (e) {
                console.error(e);
                alert('เกิดข้อผิดพลาดในการบันทึก (ไม่สามารถเชื่อมต่อไปยังเซิร์ฟเวอร์ได้)');
            }
        });
    }
</script>
