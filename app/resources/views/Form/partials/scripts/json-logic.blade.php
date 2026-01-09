{{--
/**
 * ===========================================================================================
 * ไฟล์: json-logic.blade.php
 * ===========================================================================================
 * คืออะไร: จัดการ Modal แสดง JSON โครงสร้างแบบสอบถาม
 * 
 * ทำไมต้องมี: ให้ผู้สร้างดู/คัดลอก JSON ของแบบสอบถามที่ออกแบบไว้
 *              เพื่อ:
 *              - Debug ตรวจสอบโครงสร้างข้อมูล
 *              - Export ไปใช้ที่อื่น
 *              - ทำความเข้าใจ format ข้อมูล
 * 
 * มาจากไหน: เปิดจากปุ่ม "JSON" ใน toolbar.blade.php
 * 
 * ฟังก์ชันหลัก:
 *    - buildSurveyJson(): สร้าง JSON จาก state ปัจจุบัน
 *    - updatePreviewAndJson(): อัพเดต Preview และ JSON พร้อมกัน
 *    - closeJsonModal(): ปิด modal
 *    - copyJsonBtn: คัดลอก JSON ไปยัง clipboard
 * 
 * โครงสร้าง JSON:
 *    {
 *      title: "ชื่อแบบสอบถาม",
 *      description: "คำอธิบาย",
 *      startDate: "วันเริ่ม",
 *      endDate: "วันสิ้นสุด",
 *      pages: [...] หรือ elements: [...]
 *    }
 */
--}}

<script>
    // ===========================================================================================
    // ส่วนที่ 1: ประกาศตัวแปร DOM Elements
    // ===========================================================================================
    const jsonModal = document.getElementById('jsonModal');
    const jsonContent = document.getElementById('jsonContent');
    const viewJsonBtn = document.getElementById('viewJsonBtn');
    const copyJsonBtn = document.getElementById('copyJsonBtn');
    const closeJson = document.getElementById('closeJson');
    const closeJsonFooter = document.getElementById('closeJsonFooter');

    // Update preview modal (if open) and JSON modal content to reflect current design
    function updatePreviewAndJson() {
        try {
            if (jsonContent) jsonContent.value = buildSurveyJson();
        } catch (e) {
            // ignore JSON errors
        }

        try {
            if (previewModal && !previewModal.classList.contains('hidden')) {
                renderPreviewPage();
            }
        } catch (e) {
            // ignore preview render errors
        }
    }

    function buildSurveyJson() {
        const title = document.getElementById('surveyTitle').value;
        const description = document.getElementById('surveyDesc').value;
        // Date behaviour: if start not provided, default to now; if end not provided, leave null (open-ended)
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

    if (viewJsonBtn) {
        viewJsonBtn.addEventListener('click', () => {
            jsonContent.value = buildSurveyJson();
            jsonModal.classList.remove('hidden');
            jsonModal.classList.add('flex');
            jsonContent.select();
        });
    }

    function closeJsonModal() {
        jsonModal.classList.add('hidden');
        jsonModal.classList.remove('flex');
    }

    if (closeJson) closeJson.addEventListener('click', closeJsonModal);
    if (closeJsonFooter) closeJsonFooter.addEventListener('click', closeJsonModal);

    if (copyJsonBtn) {
        copyJsonBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(jsonContent.value);
                copyJsonBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
            } catch (err) {
                // fallback select
                jsonContent.select();
                document.execCommand('copy');
                copyJsonBtn.textContent = 'คัดลอกแล้ว';
                setTimeout(() => copyJsonBtn.textContent = 'คัดลอก', 1500);
            }
        });
    }
</script>
