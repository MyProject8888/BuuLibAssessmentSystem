{{--
/**
 * ===========================================================================================
 * ไฟล์: json-logic.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์จัดการ JSON modal และการสร้าง JSON output
 *
 * ทำไมต้องมี: ให้ผู้สร้างดูโครงสร้าง JSON ของแบบสอบถาม
 *            ใช้สำหรับ debugging และการ export
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ json-modal.blade.php (UI)
 *
 * ฟังก์ชันหลัก:
 *    - buildSurveyJson(): สร้าง JSON string จาก state
 *    - updatePreviewAndJson(): อัปเดตทั้ง preview และ JSON
 *    - closeJsonModal(): ปิด modal
 *
 * การใช้งาน:
 *    - กดปุ่ม "ดู JSON" จะเปิด modal แสดง JSON
 *    - สามารถคัดลอก JSON ได้
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ตัวแปรและ Element References
     * ===========================================================================================
     */
    const jsonModal = document.getElementById('jsonModal');
    const jsonContent = document.getElementById('jsonContent');
    const viewJsonBtn = document.getElementById('viewJsonBtn');
    const copyJsonBtn = document.getElementById('copyJsonBtn');
    const closeJson = document.getElementById('closeJson');
    const closeJsonFooter = document.getElementById('closeJsonFooter');

    /*
     * ===========================================================================================
     * ส่วนที่ 2: ฟังก์ชันอัปเดต Preview และ JSON
     * ===========================================================================================
     */

    /**
     * updatePreviewAndJson - อัปเดตทั้ง preview modal และ JSON
     * คืออะไร: เรียกเมื่อมีการเปลี่ยนแปลง element
     * ทำไม: ให้ preview และ JSON สอดคล้องกับ state ปัจจุบัน
     */
    function updatePreviewAndJson() {
        try {
            if (jsonContent) jsonContent.value = buildSurveyJson();
        } catch (e) {
            // ignore JSON errors
        }

        try {
            if (previewModal && !previewModal.classList.contains('hidden')) {
                if (typeof savePreviewAnswers === 'function') {
                    try { savePreviewAnswers(); } catch (err) {} // เก็บคำตอบชั่วคราวก่อน re-render เพื่อไม่ให้สูญหาย
                }
                renderPreviewPage();
                if (typeof restorePreviewAnswers === 'function') {
                    try { restorePreviewAnswers(); } catch (err) {} // คืนค่าคำตอบหลังวาดหน้าใหม่
                }
            }
        } catch (e) {
            // ignore preview render errors
        }
    }

    /**
     * buildSurveyJson - สร้าง JSON string จาก state
     * คืออะไร: แปลง state เป็น JSON ที่อ่านง่าย
     * คืนค่า: JSON string ที่ format แล้ว (indented)
     *
     * โครงสร้าง JSON:
     *    - title: ชื่อแบบสอบถาม
     *    - description: คำอธิบาย
     *    - startDate: วันเริ่มเปิดใช้ (ISO format)
     *    - endDate: วันสิ้นสุด (ถ้าไม่กำหนด = null)
     *    - pages/elements: ข้อมูลคำถาม
     */
    function buildSurveyJson() {
        const title = document.getElementById('surveyTitle').value;
        const description = document.getElementById('surveyDesc').value;
        
        /*
         * การจัดการวันที่:
         * - ถ้าไม่กำหนดวันเริ่ม: ใช้วันปัจจุบัน
         * - ถ้าไม่กำหนดวันสิ้นสุด: ใส่ null (ไม่มีกำหนด)
         */
        const rawStart = document.getElementById('surveyStartDate') ? document.getElementById('surveyStartDate').value : '';
        const rawEnd = document.getElementById('surveyEndDate') ? document.getElementById('surveyEndDate').value : '';
        const startDate = rawStart ? new Date(rawStart).toISOString() : new Date().toISOString();
        const endDate = rawEnd ? new Date(rawEnd).toISOString() : null;

        // If pages exist, include them all; otherwise fall back to elements
        if (state.pages && state.pages.length) {
            // Normalize pages to have `name` and `elements`
            const pages = state.pages.map(p => ({
                name: p.title || p.name || '',
                elements: p.elements || []
            }));
            return JSON.stringify({
                title,
                description,
                startDate,
                endDate,
                pages
            }, null, 2);
        }
        return JSON.stringify({
            title,
            description,
            startDate,
            endDate,
            elements: state.elements
        }, null, 2);
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 3: Event Listeners - ปุ่มเปิด/ปิด/คัดลอก
     * ===========================================================================================
     */

    // ปุ่มเปิด JSON Modal
    if (viewJsonBtn) {
        viewJsonBtn.addEventListener('click', () => {
            jsonContent.value = buildSurveyJson();  // สร้าง JSON และใส่ใน textarea
            jsonModal.classList.remove('hidden');
            jsonModal.classList.add('flex');
            jsonContent.select();  // เลือกข้อความทั้งหมดเพื่อคัดลอกง่าย
        });
    }

    /**
     * closeJsonModal - ปิด JSON modal
     */
    function closeJsonModal() {
        jsonModal.classList.add('hidden');
        jsonModal.classList.remove('flex');
    }

    if (closeJson) closeJson.addEventListener('click', closeJsonModal);
    if (closeJsonFooter) closeJsonFooter.addEventListener('click', closeJsonModal);

    // ปุ่มคัดลอก JSON
    if (copyJsonBtn) {
        copyJsonBtn.addEventListener('click', async () => {
            try {
                // ใช้ Clipboard API (รองรับ browser สมัยใหม่)
                await navigator.clipboard.writeText(jsonContent.value);
                copyJsonBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
            } catch (err) {
                // fallback: ใช้ execCommand (browser เก่า)
                jsonContent.select();
                document.execCommand('copy');
                copyJsonBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
            }
        });
    }
</script>
