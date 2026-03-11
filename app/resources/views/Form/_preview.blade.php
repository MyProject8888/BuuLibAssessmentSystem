{{--
/**
 * ===========================================================================================
 * ไฟล์: _preview.blade.php
 * ===========================================================================================
 * คืออะไร: ส่วนแสดงผลแบบสอบถามสำหรับผู้ตอบ (ทั้ง preview และหน้าจริง)
 * 
 * ทำไมต้องมี: เป็นตัวแสดงผลหลักที่ผู้ตอบแบบสอบถามจะเห็น
 *              รองรับทุกประเภทคำถาม และระบบหลายหน้า (multi-page)
 * 
 * มาจากไหน: ถูกเรียกใช้ (include) จาก:
 *    - Form.blade.php สำหรับแสดงแบบสอบถามจริง
 *    - preview-modal.blade.php สำหรับดูตัวอย่างในขณะสร้าง
 * 
 * ส่วนประกอบหลัก:
 *    1. Survey Shell - กรอบหลักของแบบสอบถาม
 *    2. surveyTitle/surveyDesc - ชื่อและคำอธิบาย
 *    3. surveyForm - ฟอร์มคำถามที่ JavaScript จะสร้างเข้ามา
 *    4. Navigation buttons - ปุ่มก่อนหน้า/ถัดไป/ส่ง
 * 
 * การทำงาน:
 *    - JavaScript จะอ่านข้อมูลจาก $survey (จาก server)
 *    - สร้าง HTML สำหรับแต่ละคำถามตามประเภท
 *    - จัดการการนำทางระหว่างหน้า (รวมถึง Skip Logic)
 *    - เมื่อส่ง จะส่งข้อมูลไปยัง server ผ่าน fetch API
 */
--}}

{{-- ===========================================================================================
     ส่วนที่ 1: โครงสร้างหลักของฟอร์ม (Survey Shell)
     ===========================================================================================
     คืออะไร: กรอบภายนอกของแบบสอบถาม มีแถบสีน้ำเงินด้านบนเป็นจุดเด่น
     ทำไมต้องมี: ให้แบบสอบถามดูเป็นระเบียบ และแยกออกจากพื้นหลัง
--}}
<div class="Form" >
    <style>
        /* Styling for image selection state */
        .image-option.selected {
            border-color: #2563eb !important; /* blue-600 */
            background-color: #eff6ff; /* blue-50 */
            box-shadow: 0 0 0 2px #bfdbfe; /* ring effect */
        }

        #surveyForm img {
            max-width: 100%;
            height: auto;
        }

        .survey-image-grid,
        .image-picker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 0.75rem;
            width: 100%;
        }

        @media (min-width: 640px) {
            .survey-image-grid,
            .image-picker-grid {
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .survey-image-grid,
            .image-picker-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        .file-upload-area {
            padding: 1rem;
        }

        @media (min-width: 640px) {
            .file-upload-area {
                padding: 1.5rem;
            }
        }

        @media (max-width: 767px) {
            .Form {
                padding-bottom: 1.25rem;
                padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 1.25rem);
                padding-bottom: calc(constant(safe-area-inset-bottom) + 1.25rem);
            }
        }

        /* Panel Styling - Default (Level 1) */
        .panel-instance {
            background-color: var(--color-secondary);
            border: 1px solid #e5e7eb; /* gray-200 */
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); /* shadow-sm */
            padding: 1rem; /* p-4 on mobile */
            margin-bottom: 1rem;
            max-width: 100%; /* Prevent overflow */
            overflow-x: hidden; /* Clip inner content if needed */
        }
        
        @media (min-width: 768px) {
            .panel-instance {
                padding: 1.5rem; /* p-6 on desktop */
            }
        }

        /* Nested Panel - Level 2 */
        .panel-instance .panel-instance {
            background-color: var(--bg-soft);
            border: 1px dashed #cbd5e1; /* slate-300 */
            box-shadow: none;
            padding: 0.75rem; /* Compact padding */
            margin-bottom: 0.75rem;
        }
        
        @media (min-width: 768px) {
            .panel-instance .panel-instance {
                padding: 1.25rem;
            }
        }

        /* Nested Panel - Level 3+ */
        .panel-instance .panel-instance .panel-instance {
            background-color: #ffffff;
            border: 1px dotted #94a3b8; /* slate-400 */
        }

        /* Form Control Styling (since we use class="form-control" in JS) */
        .form-control {
            display: block;
            width: 100%;
            padding: 0.625rem 0.75rem;
            font-size: 1rem;
            line-height: 1.5;
            color: #1f2937; /* gray-800 */
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #d1d5db; /* gray-300 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            appearance: none; /* Remove default arrow for single select (we might need to add one back if we do this) */
        }

        /* Re-add arrow for single select (not multiple) */
        select.form-control:not([multiple]) {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .form-control:focus {
            border-color: #2563eb; /* blue-600 */
            outline: 0;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); /* blue-600/10 */
        }
        
        /* Multi-select specific styling */
        .form-control[multiple] {
            height: auto;
            min-height: 120px;
            padding: 0.5rem;
            background-image: none;
        }
        
        .form-control[multiple] option {
            padding: 0.5rem;
            border-radius: 0.25rem;
            margin-bottom: 2px;
            cursor: pointer;
        }
        
        .form-control[multiple] option:checked {
            background-color: #eff6ff !important; /* blue-50 */
            color: #1d4ed8 !important; /* blue-700 */
            font-weight: 500;
        }

        .form-control[multiple] option:hover {
            background-color: #f3f4f6; /* gray-100 */
        }
        
        /* Ranking Item Styling */
        .ranking-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            cursor: grab;
            transition: background-color 0.15s, box-shadow 0.15s;
            user-select: none;
            -webkit-user-select: none;
            touch-action: none; /* ป้องกันการ scroll ขณะลาก */
        }
        
        .ranking-item:hover {
            background-color: #f3f4f6;
        }
        
        .ranking-item:active {
            cursor: grabbing;
        }
        
        .ranking-item.dragging {
            opacity: 0.5;
            background-color: #e0e7ff;
            border-color: #6366f1;
        }
        
        .ranking-item.touch-dragging {
            opacity: 0.95 !important;
            background-color: white;
            border-color: #3b82f6;
        }
        
        .ranking-placeholder {
            background-color: #dbeafe !important;
            border: 2px dashed #3b82f6;
        }
        
        .survey-body {
            padding-bottom: 1.5rem;
        }
        
        .survey-shell {
            overflow-x: hidden;
            overflow-y: visible;
            min-height: auto;
        }

        #surveyFooter {
            position: sticky;
            bottom: 0;
            z-index: 20;
            padding-bottom: 1rem;
            background-color: rgba(249, 250, 251, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 1rem);
            padding-bottom: calc(constant(safe-area-inset-bottom) + 1rem);
        }

        /* Validation Error Styling */
        .question-wrapper {
            scroll-margin-top: 6rem; /* Ensure header doesn't cover on scroll */
        }

        .question-error {
            border-left: 3px solid #ef4444;
            padding-left: 12px;
            border-radius: 0.25rem;
            transition: all 0.3s ease;
        }

        .question-error .validation-error-msg {
            display: flex;
        }

        .validation-error-msg {
            display: none;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            padding-left: 2rem;
            align-items: center;
            gap: 0.25rem;
        }

        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        .question-shake {
            animation: shakeError 0.4s ease-in-out;
        }
    </style>
    <div class="max-w-3xl lg:max-w-4xl mx-auto py-4 sm:py-8 px-4">
        <div id="surveyHeadImageContainer" class="mb-4 sm:mb-6" style="display:none">
            <img id="surveyHeadImage" class="w-full rounded-lg border border-gray-200" alt="">
        </div>
        <div class="shadow-sm border border-gray-200 rounded-lg overflow-hidden mb-4 sm:mb-6" style="background-color: var(--color-secondary);">
            <div class="h-2 w-full" style="background-color: var(--color-third);"></div>
            <div class="p-4 sm:p-6 md:p-8">
                <h1 id="surveyTitle" class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">ชื่อแบบสำรวจ</h1>
                <p id="surveyDesc" class="text-gray-500">คำอธิบาย</p>
            </div>
        </div>
        <div class="shadow-sm border border-gray-200 rounded-lg overflow-hidden survey-shell" style="background-color: var(--color-secondary);">
            {{-- แถบสีน้ำเงินด้านบน - เป็นเอกลักษณ์ของแบบสอบถาม --}}
            <div class="h-2 w-full" style="background-color: var(--color-third);"></div>
            
            {{-- ===========================================================================================
                 ส่วนที่ 2: เนื้อหาหลักของฟอร์ม
                 ===========================================================================================
                 คืออะไร: พื้นที่แสดงชื่อ คำอธิบาย และคำถามทั้งหมด
            --}}
            <div class="p-4 sm:p-6 md:p-8 survey-body">
                <form id="surveyForm" class="space-y-6 sm:space-y-8"></form>
            </div>
            
            {{-- ===========================================================================================
                 ส่วนที่ 4: Footer - ปุ่มนำทางและส่งข้อมูล
                 ===========================================================================================
                 คืออะไร: แถบด้านล่างที่มีปุ่มก่อนหน้า/ถัดไป/ส่งแบบสอบถาม
                 ทำไมต้องมี: 
                    - แบบสอบถามอาจมีหลายหน้า ต้องให้ผู้ตอบเดินทางไป-กลับได้
                    - ปุ่มส่ง - เมื่อตอบครบแล้ว ส่งคำตอบไปยัง server
                 การทำงาน:
                    - JavaScript จะซ่อน/แสดงปุ่มตามหน้าปัจจุบัน
                    - หน้าแรก: ซ่อนปุ่มก่อนหน้า
                    - หน้าสุดท้าย: ซ่อนปุ่มถัดไป แสดงปุ่มส่ง
            --}}
            <div id="surveyFooter" class="px-4 sm:px-6 md:px-8 py-3 sm:py-4 border-t border-gray-100 flex flex-col sm:flex-row gap-3 sm:justify-between sm:items-center" style="background: var(--color-secondary);">
                {{-- โลโก้/ลิขสิทธิ์ --}}
                <span class="text-xs text-gray-400 order-2 sm:order-1">Powered by BUU Library</span>
                
                {{-- กลุ่มปุ่มนำทาง --}}
                <div class="flex w-full sm:w-auto flex-col sm:flex-row items-stretch sm:items-center gap-2 order-1 sm:order-2">
                    {{-- ปุ่มก่อนหน้า - ซ่อนโดย default, แสดงเมื่อไม่ใช่หน้าแรก --}}
                    <button id="prevBtn" type="button"
                        class="w-full sm:w-auto px-4 py-3 sm:py-2 rounded text-sm hidden hover:opacity-90"
                        style="background: var(--color-secondary); border:1px solid var(--color-black); color: var(--color-black)">
                        ก่อนหน้า
                    </button>
                    {{-- ปุ่มถัดไป - ซ่อนโดย default, แสดงเมื่อไม่ใช่หน้าสุดท้าย --}}
                    <button id="nextBtn" type="button"
                        class="w-full sm:w-auto px-4 py-3 sm:py-2 rounded font-medium text-sm hidden hover:opacity-90"
                        style="background: var(--color-primary); border:1px solid var(--on-primary); color: var(--on-primary)">
                        ถัดไป
                    </button>
                    {{-- ปุ่มส่งแบบสอบถาม - แสดงเมื่ออยู่หน้าสุดท้าย --}}
                    <button id="submitBtn" type="button"
                        class="w-full sm:w-auto px-6 py-3 sm:py-2 rounded font-medium text-sm hover:opacity-90"
                        style="background: var(--color-primary); border:1px solid var(--on-primary); color: var(--on-primary)">
                        ส่งแบบสอบถาม
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===========================================================================================
     ส่วนที่ 5: JavaScript - ตัวจัดการแบบสอบถาม
     ===========================================================================================
     คืออะไร: โค้ด JavaScript ที่ควบคุมการทำงานทั้งหมดของแบบสอบถาม
     
     ทำไมต้องมี: 
        - สร้างคำถามแบบ dynamic จาก JSON
        - จัดการการนำทางระหว่างหน้า (รวม Skip Logic)
        - รวบรวมและส่งคำตอบไป server
     
     โครงสร้างหลัก:
        - surveyData: ข้อมูลแบบสอบถามจาก server
        - currentPageIndex: หน้าปัจจุบันที่แสดง
        - formAnswers: เก็บคำตอบทั้งหมดจากทุกหน้า
        - pageHistory: เก็บประวัติการนำทาง (สำหรับปุ่มก่อนหน้า)
--}}
<script>
    /**
     * เริ่มต้น Lucide Icons
     * ทำไมต้องมี: ใช้แสดงไอคอนสวยๆ เช่น ลูกศร, ดาว, อัพโหลด
     */
    if (typeof window.recreateLucide === 'function') window.recreateLucide();
    // Helper: consistent input naming for panel children and recursive traversal
    if (typeof getInputName !== 'function') {
        function getInputName(el, panelContext) {
            if (panelContext && panelContext.panelId != null) {
                return `${panelContext.panelId}_${panelContext.instanceIndex}_${el.id || el.name}`;
            }
            return el.id || el.name;
        }
    }

    if (typeof forEachElementRecursive !== 'function') {
        function forEachElementRecursive(elements, cb, parent = null, panelContext = null) {
            if (!elements || !Array.isArray(elements)) return;
            elements.forEach(el => {
                cb(el, parent, panelContext);
                if (el.type === 'paneldynamic' && Array.isArray(el.templateElements)) {
                    const count = parseInt(el.panelCount || 1, 10) || 1; // จำนวนอินสแตนซ์ของ panel ที่ต้อง render
                    for (let i = 0; i < count; i++) {
                        // เดินซ้ำสำหรับ template ทุกอินสแตนซ์ พร้อมระบุ panelId และ index เพื่อสร้างชื่อ input ไม่ชนกัน
                        forEachElementRecursive(el.templateElements, cb, el, { panelId: el.id || el.name, instanceIndex: i });
                    }
                }
                if (el.elements && Array.isArray(el.elements)) {
                    forEachElementRecursive(el.elements, cb, el, panelContext);
                }
            });
        }
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.1: โหลดข้อมูลแบบสอบถาม (Survey Data)
     * ===========================================================================================
     * คืออะไร: นำข้อมูลแบบสอบถามจาก server มาใส่ตัวแปร surveyData
     * 
     * มาจากไหน: Controller ส่ง $survey มาทาง Blade template
     *            แปลงเป็น JSON แล้วใส่ใน JavaScript
     * 
     * ถ้าไม่มีข้อมูล: ใช้ข้อมูลตัวอย่างแทน (สำหรับทดสอบ)
     */
    let surveyData = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};

    // ถ้าไม่มีข้อมูลจาก server ใช้ข้อมูลตัวอย่างแทน (สำหรับทดสอบการแสดงผล)
    if (!surveyData) {
        surveyData = {
            title: "แบบสำรวจความพึงพอใจ",
            description: "กรุณาตอบแบบสำรวจด้านล่างนี้",
            pages: [
                {
                    name: "หน้าที่ 1",
                    elements: [
                        {
                            id: "q1",
                            type: "radio",
                            label: "ท่านมีความพึงพอใจต่อการบริการโดยรวมอย่างไร?",
                            placeholder: "กรุณาเลือกคำตอบ",
                            required: true,
                            options: ["พอใจมาก", "พอใจ", "ปานกลาง", "ไม่พอใจ", "ไม่พอใจมาก"]
                        },
                        {
                            id: "q2",
                            type: "rating",
                            label: "ให้คะแนนความพึงพอใจ",
                            required: true,
                            max: 5
                        },
                        {
                            id: "q3",
                            type: "textarea",
                            label: "ข้อเสนอแนะเพิ่มเติม",
                            placeholder: "กรุณากรอกข้อเสนอแนะของท่าน...",
                            required: false
                        }
                    ]
                }
            ]
        };
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.2: ตัวแปรสถานะ (State Variables)
     * ===========================================================================================
     */
    let currentPageIndex = 0;  // หน้าปัจจุบันที่กำลังแสดง (เริ่มจาก 0)
    let formAnswers = {};      // เก็บคำตอบทั้งหมดจากทุกหน้า (key: question_id, value: answer)
    let pageHistory = [];      // เก็บประวัติหน้าที่ไปมา - ใช้สำหรับปุ่ม "ก่อนหน้า" กรณี Skip Logic
    
    // File Upload Handler (Global function for onchange)
    async function handleFileUpload(input, elementId) {
        const file = input.files[0];
        if (!file) return;

        const area = document.getElementById(`area-${elementId}`);
        const content = document.getElementById(`content-${elementId}`);
        const loading = document.getElementById(`loading-${elementId}`);
        const text = document.getElementById(`filename-${elementId}`);
        const hiddenInput = document.getElementById(`input-${elementId}`);

        // Show loading
        loading.classList.remove('hidden');
        
        const fd = new FormData();
        fd.append('file', file);
        
        // Get CSRF token
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

        try {
            const res = await fetch('/form/upload-file', {
                method: 'POST',
                headers: {
                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
                },
                body: fd
            });

            if (!res.ok) throw new Error('Upload failed');
            
            const data = await res.json();
            
            // Success
            text.textContent = data.name || file.name;
            text.classList.add('text-green-600', 'font-medium');
            hiddenInput.value = data.url;
            clearQuestionError(elementId);
            
            // Add visual helper
            area.classList.add('border-green-500', 'bg-green-50');
            
        } catch (error) {
            console.error(error);
            text.textContent = 'อัปโหลดล้มเหลว กรุณาลองใหม่';
            text.classList.add('text-red-500');
            input.value = ''; // Reset input
        } finally {
            loading.classList.add('hidden');
        }
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 5.3: ฟังก์ชันเริ่มต้นแบบสอบถาม (Initialize Form)
     * ===========================================================================================
     * คืออะไร: ตั้งค่าเริ่มต้นของแบบสอบถาม - ใส่ชื่อ คำอธิบาย และแสดงหน้าแรก
     * 
     * เมื่อไหร่ถูกเรียก: ตอนโหลดหน้าเสร็จ (DOMContentLoaded)
     */
    function initForm() {
        document.getElementById('surveyTitle').textContent = surveyData.title;
        document.getElementById('surveyDesc').textContent = surveyData.description;
        try {
            const url = surveyData && surveyData.theme && surveyData.theme.headImageUrl ? String(surveyData.theme.headImageUrl).trim() : '';
            const img = document.getElementById('surveyHeadImage');
            const wrap = document.getElementById('surveyHeadImageContainer');
            if (img && wrap){
                if (url){
                    img.src = url;
                    wrap.style.display = '';
                } else {
                    img.src = '';
                    wrap.style.display = 'none';
                }
            }
        } catch (e) {}
        formAnswers = {}; // รีเซ็ตคำตอบ (สำคัญ: ป้องกันคำตอบเก่าค้างอยู่)
        renderPage(currentPageIndex); // แสดงหน้าแรก
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.4: บันทึกคำตอบหน้าปัจจุบัน (Save Current Page Answers)
     * ===========================================================================================
     * คืออะไร: รวบรวมคำตอบจากฟอร์มหน้าปัจจุบันไปเก็บใน formAnswers
     * 
     * ทำไมต้องมี: 
     *    - เมื่อเปลี่ยนหน้า ต้องเก็บคำตอบไว้ก่อน ไม่งั้นจะหาย
     *    - เมื่อส่งแบบสอบถาม ต้องรวมคำตอบจากทุกหน้า
     * 
     * วิธีทำงาน:
     *    - ดึงข้อมูลจาก FormData
     *    - คำถามแบบเลือกหลายข้อ (checkbox) จะมี [] ต่อท้ายชื่อ
     */
    function saveCurrentPageAnswers() {
        const form = document.getElementById('surveyForm');
        if (!form) return;
        
        const formData = new FormData(form);
        
        // เก็บรายชื่อ checkbox groups ที่มีในหน้านี้ เพื่อ clear ค่าเก่าก่อน
        const checkboxGroups = new Set();
        form.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            const name = cb.name.replace('[]', '');
            checkboxGroups.add(name);
        });
        
        // Clear ค่า checkbox เก่าก่อน (เพื่อจัดการกรณียกเลิกการเลือก)
        checkboxGroups.forEach(name => {
            formAnswers[name] = [];
        });
        
        for (let [key, value] of formData.entries()) {
            // ตรวจสอบว่าเป็น array (เช่น checkbox ที่เลือกได้หลายตัว)
            if (key.endsWith('[]')) {
                const cleanKey = key.replace('[]', '');
                if (!formAnswers[cleanKey]) formAnswers[cleanKey] = [];
                // เช็คว่าค่านี้ยังไม่มีใน array (ป้องกันซ้ำ)
                if (!formAnswers[cleanKey].includes(value)) {
                    formAnswers[cleanKey].push(value);
                }
            } else {
                // คำถามปกติ - เก็บค่าเดียว
                formAnswers[key] = value;
            }
        }
        
        console.log('Saved answers so far:', formAnswers);
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.4.1: คืนค่าคำตอบหลังจาก re-render (Restore Page Answers)
     * ===========================================================================================
     * คืออะไร: นำคำตอบที่บันทึกไว้ใน formAnswers กลับมาแสดงในฟอร์ม
     * 
     * ทำไมต้องมี: 
     *    - เมื่อเพิ่ม/ลบชุดคำถาม (Panel Dynamic) หน้าจะถูก re-render ใหม่
     *    - คำตอบที่กรอกไว้จะหายไป ต้องนำกลับมาแสดง
     */
    function restorePageAnswers() {
        const form = document.getElementById('surveyForm');
        if (!form) return;
        
        console.log('Restoring answers:', formAnswers);
        
        for (const [key, value] of Object.entries(formAnswers)) {
            if (value === undefined || value === null || value === '') continue;
            
            // ===== Text & Textarea =====
            const textInput = form.querySelector(`input[type="text"][name="${key}"], textarea[name="${key}"]`);
            if (textInput) {
                textInput.value = value;
                continue;
            }
            
            // ===== Radio =====
            const radioInputs = form.querySelectorAll(`input[type="radio"][name="${key}"]`);
            if (radioInputs.length > 0) {
                radioInputs.forEach((radio, index) => {
                    if (radio.value === value) {
                        selectRadio(key, index);
                    }
                });
                continue;
            }
            
            // ===== Checkbox (array values) =====
            const checkboxInputs = form.querySelectorAll(`input[type="checkbox"][name="${key}[]"]`);
            if (checkboxInputs.length > 0 && Array.isArray(value)) {
                checkboxInputs.forEach((checkbox, index) => {
                    if (value.includes(checkbox.value)) {
                        // เรียก toggleCheckbox เฉพาะเมื่อยังไม่ได้ check
                        if (!checkbox.checked) {
                            toggleCheckbox(key, index);
                        }
                    }
                });
                continue;
            }
            
            // ===== Select & Multiselect =====
            const selectInput = form.querySelector(`select[name="${key}"], select[name="${key}[]"]`);
            if (selectInput) {
                if (selectInput.multiple && Array.isArray(value)) {
                    // Multiselect
                    Array.from(selectInput.options).forEach(option => {
                        option.selected = value.includes(option.value);
                    });
                } else {
                    // Single select
                    selectInput.value = value;
                }
                continue;
            }
            
            // ===== Rating (hidden input) =====
            const ratingInput = form.querySelector(`input[type="hidden"][name="${key}"]`);
            if (ratingInput) {
                const ratingBtn = form.querySelector(`[data-rating="${key}-${value}"]`);
                if (ratingBtn) {
                    selectRating(key, parseInt(value));
                    continue;
                }
                
                // ===== Image Selection (hidden input) =====
                const imageOption = form.querySelector(`[data-image="${key}-${value}"]`);
                if (imageOption) {
                    selectImage(key, parseInt(value));
                    continue;
                }
                
                // Other hidden inputs (file upload URL, etc.)
                ratingInput.value = value; // ค่าอื่น ๆ ที่เป็น hidden เช่น URL ไฟล์อัปโหลด
                
                // Update file upload UI (if exists)
                const area = document.getElementById(`area-${key}`);
                const nameEl = document.getElementById(`filename-${key}`);
                if (area && nameEl) {
                    const url = String(value || '');
                    const parts = url.split('/').filter(Boolean);
                    const last = parts.length ? parts[parts.length - 1] : '';
                    const cleanName = last.split('?')[0]; // ตัด query string ออกเพื่อให้แสดงเป็นชื่อไฟล์ล้วน
                    if (cleanName) {
                        nameEl.textContent = cleanName;
                        nameEl.classList.add('text-green-600', 'font-medium');
                        area.classList.add('border-green-500', 'bg-green-50');
                    }
                }
            }
            
            // ===== Slider =====
            const sliderInput = form.querySelector(`input[type="range"][name="${key}"]`);
            if (sliderInput) {
                sliderInput.value = value;
                updateSliderValue(key, value);
                continue;
            }
        }
        
        console.log('Answers restored successfully');
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.5: แสดงหน้าที่กำหนด (Render Page)
     * ===========================================================================================
     * คืออะไร: สร้าง HTML สำหรับคำถามในหน้าที่ระบุ แล้วใส่ลงใน surveyForm
     * 
     * @param pageIndex - index ของหน้าที่ต้องการแสดง (เริ่มจาก 0)
     * 
     * วิธีทำงาน:
     *    1. ล้างเนื้อหาเก่าใน surveyForm
     *    2. วนลูปสร้าง HTML ของแต่ละคำถามด้วย renderElement()
     *    3. อัพเดตปุ่มนำทาง (ก่อนหน้า/ถัดไป/ส่ง)
     *    4. สร้าง Lucide icons และผูก event listeners
     */
    function renderPage(pageIndex) {
        const surveyForm = document.getElementById('surveyForm');
        const page = surveyData.pages[pageIndex];
        
        if (!page) return; // ถ้าไม่มีหน้านี้ ไม่ต้องทำอะไร
        
        surveyForm.innerHTML = ''; // ล้างเนื้อหาเก่า
        
        // สร้าง HTML สำหรับแต่ละคำถามในหน้านี้
        let visiblePageIndex = 0;
        page.elements.forEach((element, index) => {
            const isDisplay = element.displayOnly || 
                              element.type === 'image_display' || 
                              element.type === 'textblock' || 
                              element.type === 'video' ||
                              element.type === 'html' ||
                              (element.type === 'image' && (!element.options || !element.options.length)) ||
                              element.isHeading ||
                              element.type === 'heading';

            let displayNum = 0;
            if (!isDisplay) {
                visiblePageIndex++;
                displayNum = visiblePageIndex;
            }
            
            const questionDiv = document.createElement('div');
            questionDiv.className = 'space-y-3';
            questionDiv.innerHTML = renderElement(element, displayNum); 
            surveyForm.appendChild(questionDiv);
        });
        
        // อัพเดตการแสดง/ซ่อนปุ่มนำทาง
        updateNavigationButtons();
        
        // สร้าง Lucide icons ใหม่ (เพราะมี icon ใน HTML ที่เพิ่งสร้าง)
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
        
        // ผูก event listeners สำหรับ interactive elements (ranking drag/drop)
        attachEventListeners();

        // คืนค่าคำตอบที่เคยตอบไว้ (ถ้ามี)
        restorePageAnswers();
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.5.1: ฟังก์ชันเพิ่มชุดคำถาม Panel Dynamic
     * ===========================================================================================
     */
    function addPanelInstance(panelId) {
        // หา element ใน surveyData
        const page = surveyData.pages[currentPageIndex];
        if (!page) return;
        
        // Recursive find function locally defined
        const findRec = (id, list) => {
            if (!list || !Array.isArray(list)) return null;
            for (const item of list) {
                if (item.id === id) return item;
                if (item.templateElements && Array.isArray(item.templateElements)) {
                    const found = findRec(id, item.templateElements);
                    if (found) return found;
                }
            }
            return null;
        };
        
        const el = findRec(panelId, page.elements);
        if (!el || el.type !== 'paneldynamic') return;
        
        // เพิ่ม panelCount
        el.panelCount = (el.panelCount || 1) + 1;
        
        // บันทึกคำตอบปัจจุบันก่อน re-render
        saveCurrentPageAnswers();
        
        // render หน้าใหม่
        renderPage(currentPageIndex);
        
        // คืนค่าคำตอบที่บันทึกไว้
        restorePageAnswers();
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.5.2: ฟังก์ชันลบชุดคำถาม Panel Dynamic
     * ===========================================================================================
     */
    function removePanelInstance(panelId, instanceIndex) {
        // หา element ใน surveyData
        const page = surveyData.pages[currentPageIndex];
        if (!page) return;
        
        // Recursive find function locally defined
        const findRec = (id, list) => {
            if (!list || !Array.isArray(list)) return null;
            for (const item of list) {
                if (item.id === id) return item;
                if (item.templateElements && Array.isArray(item.templateElements)) {
                    const found = findRec(id, item.templateElements);
                    if (found) return found;
                }
            }
            return null;
        };
        
        const el = findRec(panelId, page.elements);
        if (!el || el.type !== 'paneldynamic') return;
        
        // ลด panelCount (minimum 1)
        if (el.panelCount > 1) {
            el.panelCount = el.panelCount - 1;
            
            // ลบคำตอบของ instance ที่ถูกลบออก
            const keysToRemove = [];
            for (const key in formAnswers) {
                if (key.startsWith(`${panelId}_${instanceIndex}_`)) {
                    keysToRemove.push(key);
                }
            }
            keysToRemove.forEach(key => delete formAnswers[key]);
            
            // Re-index คำตอบของ instance ที่อยู่หลัง instance ที่ลบ
            const tempAnswers = {};
            for (const key in formAnswers) {
                if (key.startsWith(`${panelId}_`)) {
                    const parts = key.split('_');
                    const idx = parseInt(parts[1]);
                    if (idx > instanceIndex) {
                        // ลด index ลง 1
                        parts[1] = String(idx - 1);
                        tempAnswers[parts.join('_')] = formAnswers[key];
                        delete formAnswers[key];
                    }
                }
            }
            Object.assign(formAnswers, tempAnswers);
            
            // render หน้าใหม่
            renderPage(currentPageIndex);
            
            // คืนค่าคำตอบที่บันทึกไว้
            restorePageAnswers();
        }
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5.6: สร้าง HTML สำหรับคำถามแต่ละประเภท (Render Element)
     * ===========================================================================================
     * คืออะไร: แปลงข้อมูลคำถาม (object) เป็น HTML string ตามประเภท
     * 
     * @param el - object ข้อมูลคำถาม (มี type, label, options, required ฯลฯ)
     * @param displayNum - หมายเลขลำดับที่จะแสดง (เช่น 1, 2, 3)
     * @returns HTML string สำหรับคำถามนั้น
     * 
     * รองรับประเภท:
     *    - text: ช่องกรอกข้อความสั้น
     *    - textarea: ช่องกรอกข้อความยาว
     *    - radio: ตัวเลือกเดียว (วงกลม)
     *    - checkbox: ตัวเลือกหลายข้อ (สี่เหลี่ยม)
     *    - rating: ให้คะแนน (1-5)
     *    - slider: ตัวเลื่อนเลือกค่า
     *    - select: dropdown เลือกอันเดียว
     *    - multiselect: dropdown เลือกหลายอัน
     *    - boolean: ใช่/ไม่ใช่
     *    - file: อัพโหลดไฟล์
     *    - image: เลือกรูปภาพ
     *    - ranking: จัดลำดับ (ลากได้)
     *    - video: วิดีโอ YouTube
     *    - paneldynamic: ชุดคำถามย่อย (ซ้ำได้)
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text == null ? '' : String(text);
        return div.innerHTML;
    }

    function formatMultiline(text) {
        return escapeHtml(text).replace(/\r\n|\r|\n/g, '<br>');
    }

    function renderElement(el, displayNum) {
        let html = '';
        
        if (el.type === 'heading' || el.isHeading) {
            const text = el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>';
            const desc = el.placeholder ? `<p class="text-sm text-gray-500 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(el.placeholder)}</p>` : '';
            return `<div class="space-y-1 mb-2">
                <h3 class="text-xl font-semibold text-gray-800 break-words whitespace-normal [overflow-wrap:anywhere]">${text}</h3>
                ${desc}
            </div>`;
        }
        
        if (el.type === 'textblock') {
            return `<div class="text-gray-700 leading-relaxed break-words whitespace-pre-line [overflow-wrap:anywhere] mb-2">${el.label ? formatMultiline(el.label) : '<span class="text-gray-400 italic">ข้อความ</span>'}</div>`;
        }

        /**
         * กรณีพิเศษ: element แบบ display-only (แสดงอย่างเดียว ไม่ต้องตอบ)
         * - video: แสดงวิดีโอ YouTube embed
         * - image: แสดงรูปภาพ
         */
        const isDisplayOnly = el.displayOnly || 
                              el.type === 'image_display' || 
                              el.type === 'textblock' || 
                              el.type === 'video' || 
                              el.type === 'html' || 
                              (el.type === 'image' && (!el.options || !el.options.length));

        if (isDisplayOnly) {
            if (el.type === 'video') {
                const embedUrl = toYouTubeEmbed(el.videoUrl);
                if (embedUrl) {
                    html += `<div class="aspect-video rounded overflow-hidden border">
                        <iframe src="${embedUrl}" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>`;
                }
            } else if ((el.type === 'image' || el.type === 'image_display') && el.options && el.options.length) {
                // Width and Height styles for display images
                const wStyle = el.imageWidth ? `max-width:100%; width:${el.imageWidth}px;` : 'max-width:100%; width:100%;'; 
                const hStyle = el.imageHeight ? `height:${el.imageHeight}px;` : 'height:auto;';
                const fitClass = el.imageFit ? `object-${el.imageFit}` : 'object-cover';

                html += `<div class="survey-image-grid">`;
                el.options.forEach(src => {
                    html += `<img src="${src}" alt="" class="rounded border ${fitClass}" style="${wStyle} ${hStyle}">`;
                });
                html += `</div>`;
            } else if (el.type === 'html') {
                const content = (el.html ?? el.content ?? el.label ?? '').toString();
                html += `<div class="text-gray-700 break-words whitespace-normal">${content}</div>`;
            } else if (el.type === 'image') {
                html += `<div class="bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400 p-6">
                    <i data-lucide="image" class="w-6 h-6"></i>
                </div>`;
            }
            return html;
        }
        
        // Wrap non-display elements with a question wrapper for validation targeting
        html += `<div data-question-id="${el.id}" class="question-wrapper">`;
        
        /**
         * ส่วนหัวของคำถาม: หมายเลข + ข้อความคำถาม
         * - displayNum: วงกลมแสดงลำดับ (1, 2, 3...)
         * - label: ข้อความคำถาม
         * - ดอกจัน (*): แสดงถ้าคำถามนี้บังคับตอบ
         */
        const badgeHtml = displayNum ? `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500 flex-shrink-0">${displayNum}</span>` : '';
        html += `<div class="flex items-start gap-3 mb-3">
            ${badgeHtml}
            <div class="flex-1 min-w-0">
                <label class="block text-base font-semibold text-gray-800 break-words whitespace-normal">${el.label}${el.required ? '<span class="required-asterisk">*</span>' : ''}</label>
            </div>
        </div>`;
        
        // Determine indentation class - less indent on mobile, full on desktop
        // For panel dynamic, use minimal indent on mobile to maximize space
        const indentClass = el.type === 'paneldynamic' ? 'ml-0 md:ml-8' : 'ml-4 md:ml-8';

        // คำอธิบายเพิ่มเติม (placeholder) - ถ้ามี
        if (el.placeholder) {
            html += `<p class="text-sm text-gray-500 mb-3 ${indentClass} whitespace-pre-line">${formatMultiline(el.placeholder)}</p>`;
        }
        
        // เริ่มสร้าง input ตามประเภท
        html += `<div class="${indentClass}">`;
        
        switch(el.type) {
            case 'text':
                html += `<input type="text" name="${el.id}" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''} oninput="clearQuestionError('${el.id}')">`;
                break;
                
            case 'textarea':
                html += `<textarea name="${el.id}" rows="4" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''} oninput="clearQuestionError('${el.id}')"></textarea>`;
                break;
                
            case 'radio':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="radio-option" onclick="selectRadio('${el.id}', ${i})">
                        <div class="radio-circle" data-radio="${el.id}-${i}"></div>
                        <span class="text-gray-700 break-words whitespace-normal [overflow-wrap:anywhere]">${opt}</span>
                        <input type="radio" name="${el.id}" value="${opt}" class="hidden" ${el.required ? 'required' : ''}>
                    </div>`;
                });
                html += `</div>`;
                break;
                
            case 'checkbox':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="checkbox-option" onclick="toggleCheckbox('${el.id}', ${i})">
                        <div class="checkbox-square" data-checkbox="${el.id}-${i}"></div>
                        <span class="text-gray-700 break-words whitespace-normal [overflow-wrap:anywhere]">${opt}</span>
                        <input type="checkbox" name="${el.id}[]" value="${opt}" class="hidden">
                    </div>`;
                });
                html += `</div>`;
                break;
                
            case 'rating':
                html += `<div class="flex items-center justify-center gap-2 py-4 flex-wrap">`;
                const startVal = el.start || 1;
                const maxVal = el.max || (startVal + 4);
                for (let i = startVal; i <= maxVal; i++) {
                    html += `<button type="button" class="rating-button w-10 h-10 md:w-12 md:h-12 text-sm md:text-base" onclick="selectRating('${el.id}', ${i})" data-rating="${el.id}-${i}">
                        ${i}
                    </button>`;
                }
                html += `</div>
                <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                break;
                
            case 'slider':
                html += `<div class="slider-container">
                    <input type="range" name="${el.id}" class="slider-input" min="${el.min || 0}" max="${el.max || 100}" step="${el.step || 1}" value="${el.min || 0}" oninput="updateSliderValue('${el.id}', this.value)">
                    <div class="flex justify-between text-xs text-gray-500 mt-2">
                        <span>${el.min || 0}</span>
                        <span id="slider-value-${el.id}" class="font-medium text-blue-600">${el.min || 0}</span>
                        <span>${el.max || 100}</span>
                    </div>
                </div>`;
                break;
                
            case 'select':
                html += `<select name="${el.id}" class="form-control" ${el.required ? 'required' : ''} onchange="clearQuestionError('${el.id}')">
                    <option value="">กรุณาเลือก...</option>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
                
            case 'multiselect':
                html += `<select name="${el.id}[]" class="form-control" multiple ${el.required ? 'required' : ''} onchange="clearQuestionError('${el.id}')">`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
                
            case 'boolean':
                html += `<div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-6">
                    <div class="radio-option" onclick="selectRadio('${el.id}', 0)">
                        <div class="radio-circle" data-radio="${el.id}-0"></div>
                        <span>${el.trueLabel || 'ใช่'}</span>
                        <input type="radio" name="${el.id}" value="true" class="hidden" ${el.required ? 'required' : ''}>
                    </div>
                    <div class="radio-option" onclick="selectRadio('${el.id}', 1)">
                        <div class="radio-circle" data-radio="${el.id}-1"></div>
                        <span>${el.falseLabel || 'ไม่ใช่'}</span>
                        <input type="radio" name="${el.id}" value="false" class="hidden" ${el.required ? 'required' : ''}>
                    </div>
                </div>`;
                break;
                
            case 'file':
                html += `<div class="file-upload-area relative border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors" id="area-${el.id}">
                    <div id="content-${el.id}" class="pointer-events-none">
                        <i data-lucide="upload-cloud" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
                        <p class="text-gray-500" id="filename-${el.id}">คลิกเพื่ออัปโหลดไฟล์</p>
                        <p class="text-xs text-gray-400 mt-1">ไฟล์ขนาดไม่เกิน 20MB</p>
                    </div>
                    <div id="loading-${el.id}" class="hidden absolute inset-0 flex items-center justify-center bg-white bg-opacity-80 z-20">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                    <input type="file" id="file-${el.id}" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" ${el.required ? 'required' : ''} onchange="handleFileUpload(this, '${el.id}')">
                    <input type="hidden" name="${el.id}" id="input-${el.id}">
                </div>`;
                break;
                
            case 'image':
                if (el.options && el.options.length) {
                    // Width and Height styles
                    const wStyle = el.imageWidth ? `max-width:100%; width:${el.imageWidth}px;` : 'max-width:100%;';
                    const hStyle = el.imageHeight ? `height:${el.imageHeight}px;` : '';
                    const containerStyle = wStyle + hStyle;
                    
                    // Aspect ratio: use only if no width AND no height specified
                    let aspectClass = (!el.imageWidth && !el.imageHeight) ? 'aspect-video' : '';
                    
                    // Image dimensions: use h-full only if container has height, otherwise use h-auto
                    const imgHeightClass = el.imageHeight ? 'h-full' : 'h-auto';
                    
                    const fitClass = el.imageFit ? `object-${el.imageFit}` : 'object-cover';

                    html += `<div class="image-picker-grid">`;
                    el.options.forEach((src, i) => {
                        html += `<div class="image-option cursor-pointer border-2 border-transparent hover:border-blue-200 rounded-lg overflow-hidden transition-all ${aspectClass}" onclick="selectImage('${el.id}', ${i})" data-image="${el.id}-${i}" style="${containerStyle}">
                            <img src="${src}" alt="Option ${i + 1}" class="w-full ${imgHeightClass} ${fitClass}">
                        </div>`;
                    });
                    html += `</div>
                    <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                }
                break;
                
            case 'ranking':
                html += `<div id="ranking-${el.id}" class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="ranking-item" draggable="true" data-rank-id="${i}">
                        <i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i>
                        <span class="text-gray-700 flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere]">${opt}</span>
                    </div>`;
                });
                html += `</div>
                <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                break;
                
            case 'paneldynamic':
                // Render panel instances
                const panelCount = el.panelCount || 1;
                const allowAdd = el.allowAdd !== false; // default true
                const allowRemove = el.allowRemove !== false; // default true
                const addRowText = el.addRowText || 'เพิ่มชุดคำถาม';
                
                // Use originalId if available (for nested panels), otherwise el.id
                const logicId = el.originalId || el.id;
                
                html += `<div class="paneldynamic-container" data-panel-id="${logicId}" data-panel-count="${panelCount}">`;
                
                for (let pi = 0; pi < panelCount; pi++) {
                    html += `<div class="panel-instance" data-instance-index="${pi}">
                        <div class="flex justify-between items-center mb-4 pb-2 border-b border-gray-200/50">
                            <div class="text-sm font-semibold text-gray-700">ชุดที่ ${pi + 1}</div>
                            ${allowRemove && panelCount > 1 ? `
                            <button type="button" class="remove-panel-btn text-red-500 hover:text-red-700 text-sm flex items-center gap-1 transition-colors px-2 py-1 rounded hover:bg-red-50" onclick="removePanelInstance('${logicId}', ${pi})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                <span>ลบชุดนี้</span>
                            </button>` : ''}
                        </div>
                        <div class="space-y-6">`;
                    
                        let visibleIndex = 0;
                    (el.templateElements || []).forEach((child, ci) => {
                            // Conditions to skip numbering: displayOnly, simple display image (no options), or video
                            const isDisplay = child.displayOnly || 
                                              child.type === 'image_display' || 
                                              child.type === 'textblock' || 
                                              child.type === 'video' ||
                                              child.type === 'html' || 
                                              (child.type === 'image' && (!child.options || !child.options.length)) ||
                                              child.isHeading ||
                                              child.type === 'heading';
                            
                            let childNumDisplay = 0;
                            if (!isDisplay) {
                                visibleIndex++;
                                childNumDisplay = visibleIndex;
                            }

                            // if (!child.displayOnly) {
                                // For nested elements, construct unique id based on current panel instance
                                // format: panelInstanceId_childId
                                // Since el.id is already the instance ID (because renderPanelElement sets it),
                                // we can use it directly as prefix.
                                const childId = `${el.id}_${child.id}`; // Wait, el.id is already unique for this level instance?
                                
                                // renderPanelElement calls: copy.id = id;
                                // So 'el.id' passed here is "TopPanelId_0_NestedPanelId"
                                // childID for child of nested panel will be "TopPanelId_0_NestedPanelId_childId"
                                const childInstanceId = `${el.id}_${pi}_${child.id}`;
                                
                                // pass the parent's display number so children are numbered like "4.1", "4.2"
                                // If it's a display element, we pass 0 or current - renderElement handles suppression of number block
                                // But passing correct counter ensures the next valid question gets correct number.
                                html += renderPanelElement(child, childInstanceId, displayNum, childNumDisplay);
                        // }
                    });
                    
                    html += `</div></div>`;
                }
                
                // ปุ่มเพิ่มชุดคำถาม
                if (allowAdd) {
                    html += `<button type="button" class="add-panel-btn w-full py-3 border-2 border-dashed border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-400 transition-colors flex items-center justify-center gap-2" onclick="addPanelInstance('${logicId}')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
                        <span>${addRowText}</span>
                    </button>`;
                }
                
                html += `</div>`;
                break;
        }
        
        html += `</div>`;
        
        // Error message placeholder (hidden by default, shown by validation)
        html += `<div class="validation-error-msg"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> กรุณาตอบคำถามข้อนี้</div>`;
        
        html += `</div>`; // close question-wrapper
        
        return html;
    }
    
    // Render element inside panel by delegating to renderElement so markup, badge and spacing match exactly
    function renderPanelElement(el, id, panelNum, childNum) {
        const copy = Object.assign({}, el);
        // Important: Keep original id for panel dynamic finding, but change name??
        // Currently renderElement uses el.id for name=""
        // If we change el.id, recursive nesting might break finding the child panel definition by ID.
        // But for display logic (inputs), we need unique IDs.
        
        // Correct approach:
        // 1. If 'el' is a panel dynamic, we MUST NOT change its ID, because addPanelInstance uses ID to find definition.
        //    However, unique name is needed for instance tracking.
        //    'addPanelInstance' searches by ID in the definition tree.
        
        if (el.type === 'paneldynamic') {
             // For nested panels, we need to pass the original ID to addPanelInstance ??
             // Actually, renderElement uses el.id in onclick="addPanelInstance('${el.id}')"
             // If we change copy.id to "panel1_0_panel2", then addPanelInstance("panel1_0_panel2") will fail finding definition "panel2".
             
             // So for paneldynamic, we should keep the ID as original for logical operations,
             // BUT we might need unique ID for DOM?
             // Actually, renderElement uses el.id for "name" and for "onclick".
             // We have a conflict:
             // - onclick needs ORIGINAL definition ID.
             // - name/id needs UNIQUE instance ID.
             
             // Let's modify renderElement to distinguish logical ID vs instance ID?
             // Or, stick with the current recursive structure but when calling addPanelInstance, pass the original ID?
             // But 'renderPanelElement' changes the ID here: copy.id = id;
             
             // If copy.id is changed, then onclick="addPanelInstance('${copy.id}')" will pass the modified ID.
             // This is likely the bug! "panel1_0_panel2" is passed, but findRec looks for "panel2".
             
             // FIX: We need to modify renderElement to accept an override ID or something?
             // OR, better, in renderElement's paneldynamic case, use a property 'originalId' if available?
             
             copy.originalId = el.id; 
        }
        
        copy.id = id; // ensure unique input `name`
        const displayNum = childNum ? `${panelNum}.${childNum}` : 0;
        return renderElement(copy, displayNum);
    }
    
    // Event handlers
    function selectRadio(name, index) {
        clearQuestionError(name);
        // Clear all radio circles for this question
        document.querySelectorAll(`[data-radio^="${name}-"]`).forEach(circle => {
            circle.classList.remove('checked');
        });
        
        // Mark selected
        const circle = document.querySelector(`[data-radio="${name}-${index}"]`);
        if (circle) circle.classList.add('checked');
        
        // Check the hidden radio input
        const inputs = document.querySelectorAll(`input[name="${name}"]`);
        if (inputs[index]) inputs[index].checked = true;
    }
    
    function toggleCheckbox(name, index) {
        clearQuestionError(name);
        const square = document.querySelector(`[data-checkbox="${name}-${index}"]`);
        const input = document.querySelectorAll(`input[name="${name}[]"]`)[index];
        
        if (square && input) {
            square.classList.toggle('checked');
            input.checked = !input.checked;
        }
    }
    
    function selectRating(name, value) {
        clearQuestionError(name);
        // Clear all rating buttons for this question
        document.querySelectorAll(`[data-rating^="${name}-"]`).forEach(btn => {
            btn.classList.remove('selected');
        });
        
        // Mark selected
        const btn = document.querySelector(`[data-rating="${name}-${value}"]`);
        if (btn) btn.classList.add('selected');
        
        // Set hidden input value
        const input = document.querySelector(`input[name="${name}"]`);
        if (input) input.value = value;
    }
    
    function updateSliderValue(name, value) {
        const display = document.getElementById(`slider-value-${name}`);
        if (display) display.textContent = value;
    }
    
    function selectImage(name, index) {
        clearQuestionError(name);
        // Clear all image selections for this question
        document.querySelectorAll(`[data-image^="${name}-"]`).forEach(img => {
            img.classList.remove('selected');
        });
        
        // Mark selected
        const img = document.querySelector(`[data-image="${name}-${index}"]`);
        if (img) img.classList.add('selected');
        
        // Set hidden input value
        const input = document.querySelector(`input[name="${name}"]`);
        if (input) input.value = index;
    }
    
    function attachEventListeners() {
        // Ranking drag and drop
        document.querySelectorAll('[id^="ranking-"]').forEach(container => {
            const items = container.querySelectorAll('.ranking-item');
            items.forEach(item => {
                // Desktop events (mouse)
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragover', handleDragOver);
                item.addEventListener('drop', handleDrop);
                item.addEventListener('dragend', handleDragEnd);
                
                // Mobile events (touch) - ใช้ passive: false เพื่อให้ preventDefault() ทำงานได้
                item.addEventListener('touchstart', handleTouchStart, { passive: false });
                item.addEventListener('touchmove', handleTouchMove, { passive: false });
                item.addEventListener('touchend', handleTouchEnd, { passive: false });
            });
            
            // Initialize ranking value with current order
            updateRankingValue(container);
        });
    }
    
    let draggedItem = null;
    
    // ===== Desktop Drag and Drop (Mouse Events) =====
    function handleDragStart(e) {
        draggedItem = this;
        this.classList.add('dragging');
    }
    
    function handleDragOver(e) {
        e.preventDefault();
    }
    
    function handleDrop(e) {
        e.preventDefault();
        if (draggedItem !== this) {
            const parent = this.parentNode;
            const draggedIndex = Array.from(parent.children).indexOf(draggedItem);
            const targetIndex = Array.from(parent.children).indexOf(this);
            
            if (draggedIndex < targetIndex) {
                parent.insertBefore(draggedItem, this.nextSibling);
            } else {
                parent.insertBefore(draggedItem, this);
            }
        }
    }
    
    function handleDragEnd(e) {
        this.classList.remove('dragging');
        
        // Update ranking value after drag end
        const container = this.closest('[id^="ranking-"]');
        if (container) {
            updateRankingValue(container);
        }
    }
    
    /**
     * Update hidden input value for ranking question
     * เก็บลำดับของ items เป็น JSON array
     */
    function updateRankingValue(container) {
        const rankingId = container.id.replace('ranking-', '');
        const hiddenInput = document.querySelector(`input[type="hidden"][name="${rankingId}"]`);
        if (!hiddenInput) return;
        
        const items = container.querySelectorAll('.ranking-item');
        const orderedValues = [];
        items.forEach(item => {
            // Get the text content (option label)
            const span = item.querySelector('span');
            if (span) {
                orderedValues.push(span.textContent.trim());
            }
        });
        
        // Store as JSON string
        hiddenInput.value = JSON.stringify(orderedValues);
        console.log('Updated ranking value:', rankingId, orderedValues);
    }
    
    // ===== Mobile Touch Events for Ranking =====
    let touchDraggedItem = null;
    let touchStartY = 0;
    let touchCurrentY = 0;
    let placeholder = null;
    let originalNextSibling = null;
    
    function handleTouchStart(e) {
        // ป้องกันการ scroll หน้าจอขณะลาก
        const touch = e.touches[0];
        touchDraggedItem = this;
        touchStartY = touch.clientY;
        touchCurrentY = touch.clientY;
        
        // เก็บตำแหน่งเดิม
        originalNextSibling = this.nextSibling;
        
        // สร้าง placeholder
        placeholder = document.createElement('div');
        placeholder.className = 'ranking-placeholder';
        placeholder.style.height = this.offsetHeight + 'px';
        placeholder.style.backgroundColor = '#e5e7eb';
        placeholder.style.borderRadius = '0.5rem';
        placeholder.style.marginBottom = '0.5rem';
        
        // เพิ่ม style สำหรับ item ที่กำลังลาก
        this.classList.add('dragging', 'touch-dragging');
        this.style.position = 'fixed';
        this.style.zIndex = '1000';
        this.style.width = this.parentNode.offsetWidth + 'px';
        this.style.left = this.parentNode.getBoundingClientRect().left + 'px';
        this.style.top = touch.clientY - (this.offsetHeight / 2) + 'px';
        this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.15)';
        this.style.opacity = '0.95';
        
        // ใส่ placeholder ในตำแหน่งเดิม
        this.parentNode.insertBefore(placeholder, originalNextSibling);
    }
    
    function handleTouchMove(e) {
        if (!touchDraggedItem) return;
        
        // ป้องกัน scroll ขณะลาก
        e.preventDefault();
        
        const touch = e.touches[0];
        touchCurrentY = touch.clientY;
        
        // ขยับ item ตาม touch
        touchDraggedItem.style.top = touch.clientY - (touchDraggedItem.offsetHeight / 2) + 'px';
        
        // หา item ที่อยู่ใต้ touch point
        const parent = placeholder.parentNode;
        const siblings = Array.from(parent.querySelectorAll('.ranking-item:not(.touch-dragging)'));
        
        for (const sibling of siblings) {
            const rect = sibling.getBoundingClientRect();
            const midY = rect.top + rect.height / 2;
            
            if (touch.clientY < midY) {
                // ย้าย placeholder ไปก่อน sibling นี้
                if (sibling !== placeholder.nextSibling) {
                    parent.insertBefore(placeholder, sibling);
                }
                break;
            } else if (sibling === siblings[siblings.length - 1]) {
                // ถ้าอยู่หลังสุด ให้ย้าย placeholder ไปท้ายสุด
                if (placeholder.nextSibling !== null) {
                    parent.appendChild(placeholder);
                }
            }
        }
    }
    
    function handleTouchEnd(e) {
        if (!touchDraggedItem) return;
        
        // รีเซ็ต style
        touchDraggedItem.classList.remove('dragging', 'touch-dragging');
        touchDraggedItem.style.position = '';
        touchDraggedItem.style.zIndex = '';
        touchDraggedItem.style.width = '';
        touchDraggedItem.style.left = '';
        touchDraggedItem.style.top = '';
        touchDraggedItem.style.boxShadow = '';
        touchDraggedItem.style.opacity = '';
        
        // ย้าย item ไปที่ตำแหน่งของ placeholder
        if (placeholder && placeholder.parentNode) {
            placeholder.parentNode.insertBefore(touchDraggedItem, placeholder);
            placeholder.remove();
        }
        
        // Update ranking value after touch end
        const container = touchDraggedItem ? touchDraggedItem.closest('[id^="ranking-"]') : null;
        if (container) {
            updateRankingValue(container);
        }
        
        // รีเซ็ตตัวแปร
        touchDraggedItem = null;
        placeholder = null;
        originalNextSibling = null;
    }
    
    function toYouTubeEmbed(url) {
        if (!url) return null;
        try {
            const m = url.match(/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{11})/);
            if (m && m[1]) return 'https://www.youtube.com/embed/' + m[1];
            const q = new URL(url, window.location.href);
            if (q.searchParams && q.searchParams.get('v')) {
                return 'https://www.youtube.com/embed/' + q.searchParams.get('v');
            }
        } catch (err) {
            // ignore
        }
        return null;
    }
    
    // Navigation
    function updateNavigationButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const pagesCount = surveyData.pages.length;
        
        // แสดงปุ่มก่อนหน้าถ้ามี history (รองรับ skip logic)
        if (pageHistory.length > 0) {
            prevBtn.classList.remove('hidden');
        } else {
            prevBtn.classList.add('hidden');
        }
        
        if (currentPageIndex < pagesCount - 1) {
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else {
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        }
    }
    
    /**
     * ===========================================================================================
     * ส่วน Validation: ตรวจสอบคำตอบที่จำเป็นในหน้าปัจจุบัน
     * ===========================================================================================
     * ทำไมต้องมี: browser ไม่ validate hidden input (rating, image, ranking)
     *             และ checkbox group ต้องตรวจสอบเอง
     */
    function clearQuestionError(elementId) {
        const wrapper = document.querySelector(`[data-question-id="${elementId}"]`);
        if (wrapper) {
            wrapper.classList.remove('question-error', 'question-shake');
        }
    }
    
    /**
     * ตรวจสอบว่า element ที่กำหนดมีคำตอบหรือไม่
     * @returns {boolean} true = มีคำตอบแล้ว
     */
    function isElementAnswered(el, elementId) {
        const form = document.getElementById('surveyForm');
        if (!form) return true;
        
        switch(el.type) {
            case 'text':
            case 'textarea': {
                const input = form.querySelector(`[name="${elementId}"]`);
                return input && input.value.trim() !== '';
            }
            case 'radio':
            case 'boolean': {
                const checked = form.querySelector(`input[name="${elementId}"]:checked`);
                return !!checked;
            }
            case 'checkbox': {
                const checked = form.querySelectorAll(`input[name="${elementId}[]"]:checked`);
                return checked.length > 0;
            }
            case 'rating':
            case 'image': {
                const hidden = form.querySelector(`input[type="hidden"][name="${elementId}"]`);
                return hidden && hidden.value.trim() !== '';
            }
            case 'ranking': {
                const hidden = form.querySelector(`input[type="hidden"][name="${elementId}"]`);
                return hidden && hidden.value.trim() !== '' && hidden.value !== '[]';
            }
            case 'select': {
                const select = form.querySelector(`select[name="${elementId}"]`);
                return select && select.value !== '';
            }
            case 'multiselect': {
                const select = form.querySelector(`select[name="${elementId}[]"]`);
                return select && Array.from(select.selectedOptions).length > 0;
            }
            case 'file': {
                const hidden = form.querySelector(`input[type="hidden"][name="${elementId}"]`);
                return hidden && hidden.value.trim() !== '';
            }
            case 'slider':
                return true; // slider always has a value
            case 'paneldynamic':
                return true; // panel itself is not validated, children are
            default:
                return true;
        }
    }
    
    /**
     * ตรวจสอบคำตอบที่ required ทั้งหมดในหน้าปัจจุบัน
     * @returns {boolean} true = ผ่านทั้งหมด
     */
    function validateCurrentPage() {
        const page = surveyData.pages[currentPageIndex];
        if (!page || !page.elements) return true;
        
        const form = document.getElementById('surveyForm');
        if (!form) return true;
        
        // ลบ error เก่าทั้งหมด
        form.querySelectorAll('.question-error').forEach(el => {
            el.classList.remove('question-error', 'question-shake');
        });
        
        const errors = [];
        
        // ฟังก์ชันตรวจสอบ element เดี่ยว
        function checkElement(el, elementId) {
            // ข้าม display-only elements
            if (el.displayOnly || el.type === 'image_display' || el.type === 'textblock' || el.type === 'video' || el.type === 'html' || el.isHeading || el.type === 'heading') return;
            // ข้าม image ที่ไม่มี options (display-only)
            if (el.type === 'image' && (!el.options || !el.options.length)) return;
            
            if (!el.required) return;
            
            if (!isElementAnswered(el, elementId)) {
                const wrapper = form.querySelector(`[data-question-id="${elementId}"]`);
                if (wrapper) {
                    errors.push({ element: el, elementId: elementId, wrapper: wrapper });
                }
            }
        }
        
        // ตรวจสอบทุก element ในหน้า (รวม panel children)
        page.elements.forEach(el => {
            checkElement(el, el.id);
            
            if (el.type === 'paneldynamic' && el.templateElements && Array.isArray(el.templateElements)) {
                const panelCount = el.panelCount || 1;
                for (let pi = 0; pi < panelCount; pi++) {
                    el.templateElements.forEach(child => {
                        const childId = `${el.id}_${pi}_${child.id}`;
                        checkElement(child, childId);
                    });
                }
            }
        });
        
        if (errors.length === 0) return true;
        
        // แสดง error บนทุกข้อที่ยังไม่ได้ตอบ
        errors.forEach(err => {
            err.wrapper.classList.add('question-error', 'question-shake');
            // ลบ shake animation หลังจบ เพื่อให้ trigger ใหม่ได้
            err.wrapper.addEventListener('animationend', () => {
                err.wrapper.classList.remove('question-shake');
            }, { once: true });
        });
        
        // Scroll ไปข้อแรกที่ยังไม่ตอบ
        if (errors[0] && errors[0].wrapper) {
            errors[0].wrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        
        return false;
    }
    
    document.getElementById('prevBtn').addEventListener('click', () => {
        // บันทึกคำตอบหน้าปัจจุบันก่อน
        saveCurrentPageAnswers();
        
        // ใช้ history เพื่อกลับไปหน้าที่มาจริงๆ (รองรับ skip logic)
        if (pageHistory.length > 0) {
            currentPageIndex = pageHistory.pop();
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
    
    document.getElementById('nextBtn').addEventListener('click', () => {
        // Custom validation สำหรับทุกประเภทคำถาม (รวม hidden inputs)
        if (!validateCurrentPage()) {
            return;
        }
        
        // บันทึกคำตอบหน้าปัจจุบันก่อนเปลี่ยนหน้า
        saveCurrentPageAnswers();
        
        const currentPageBeforeMove = currentPageIndex;
        
        // ตรวจสอบ Skip Logic
        const skipTarget = evaluateSkipLogicForPage(currentPageIndex);
        
        if (skipTarget === '__submit__') {
            // ข้ามไปส่งแบบฟอร์มเลย
            document.getElementById('submitBtn').click();
            return;
        }
        
        if (typeof skipTarget === 'number' && skipTarget >= 0 && skipTarget < surveyData.pages.length) {
            // Skip ไปหน้าที่กำหนด
            pageHistory.push(currentPageBeforeMove);
            currentPageIndex = skipTarget;
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        
        // Default: ไปหน้าถัดไปปกติ
        if (currentPageIndex < surveyData.pages.length - 1) {
            pageHistory.push(currentPageBeforeMove);
            currentPageIndex++;
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
    
    /**
     * ===== SKIP LOGIC FUNCTIONS =====
     */
    
    /**
     * รวบรวมคำตอบจากหน้าปัจจุบัน
     */
    function collectCurrentPageAnswers() {
        const answers = {};
        const form = document.getElementById('surveyForm');
        if (!form) return answers;
        
        // Radio
        form.querySelectorAll('input[type="radio"]:checked').forEach(input => {
            if (input.name) answers[input.name] = input.value;
        });
        
        // Select
        form.querySelectorAll('select').forEach(select => {
            if (select.name && select.value) {
                answers[select.name.replace('[]', '')] = select.value;
            }
        });
        
        // Checkbox (multiple values)
        const checkboxGroups = {};
        form.querySelectorAll('input[type="checkbox"]:checked').forEach(input => {
            const name = input.name.replace('[]', '');
            if (!checkboxGroups[name]) checkboxGroups[name] = [];
            checkboxGroups[name].push(input.value);
        });
        Object.assign(answers, checkboxGroups);
        
        // Hidden inputs (for rating, image selection, etc.)
        form.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (input.name && input.value) {
                answers[input.name] = input.value;
            }
        });
        
        return answers;
    }
    
    /**
     * ประเมิน Skip Logic สำหรับหน้าปัจจุบัน
     * @returns {number|string|null} - page index, '__submit__', หรือ null
     */
    function evaluateSkipLogicForPage(pageIndex) {
        const page = surveyData.pages[pageIndex];
        if (!page || !page.elements) return null;
        
        const answers = collectCurrentPageAnswers();
        console.log('Skip Logic - Collected answers:', answers);
        
        /**
         * ฟังก์ชันช่วยตรวจสอบ skip rules ของ element
         * @returns {number|string|null} - page index, '__submit__', หรือ null ถ้าไม่มี rule ที่ตรง
         */
        function checkElementSkipRules(el, elementId) {
            if (!el.skipRules || el.skipRules.length === 0) return null;
            
            // ค้นหาคำตอบ - ลองหาทั้ง id ปกติและ id ที่มี prefix ของ panel
            let answer = answers[elementId] || answers[el.id] || answers[el.name];
            
            // ถ้าหาไม่เจอโดยตรง ลองหาจาก pattern ที่เป็น panel child (parentId_instanceIdx_childId)
            if (answer === undefined) {
                for (const key of Object.keys(answers)) {
                    // ตรวจสอบว่า key ลงท้ายด้วย _childId
                    if (key.endsWith('_' + el.id) || key.includes('_' + el.id + '_')) {
                        answer = answers[key];
                        console.log('Found panel child answer for', el.id, ':', answer, 'from key:', key);
                        break;
                    }
                }
            }
            
            console.log('Checking skip rules for element:', el.id, 'answer:', answer);
            
            if (answer === undefined || answer === '') return null;
            
            for (const rule of el.skipRules) {
                if (!rule.condition || !rule.targetPageId) continue;
                
                const conditionMet = evaluateCondition(rule.condition, answer);
                console.log('Rule:', rule, 'Condition met:', conditionMet);
                
                if (conditionMet) {
                    if (rule.targetPageId === '__submit__') {
                        return '__submit__';
                    }
                    
                    // targetPageId เป็น index (string)
                    const targetIndex = parseInt(rule.targetPageId, 10);
                    if (!isNaN(targetIndex) && targetIndex >= 0 && targetIndex < surveyData.pages.length) {
                        return targetIndex;
                    }
                }
            }
            
            return null;
        }
        
        // ตรวจสอบ elements ทั้งหมดในหน้า รวมถึง elements ภายใน panel
        for (const el of page.elements) {
            // ตรวจสอบ element หลัก
            const result = checkElementSkipRules(el, el.id);
            if (result !== null) return result;
            
            // ถ้าเป็น panel (paneldynamic) ให้ตรวจสอบ child elements ด้วย
            if (el.type === 'paneldynamic' && el.templateElements && Array.isArray(el.templateElements)) {
                const panelCount = el.panelCount || 1;
                for (let pi = 0; pi < panelCount; pi++) {
                    for (const child of el.templateElements) {
                        const childId = `${el.id}_${pi}_${child.id}`;
                        const childResult = checkElementSkipRules(child, childId);
                        if (childResult !== null) return childResult;
                    }
                }
            }
        }
        
        return null;
    }
    
    /**
     * ประเมินเงื่อนไขเดี่ยว
     */
    function evaluateCondition(condition, answer) {
        const operator = condition.operator || 'equals';
        const targetValue = condition.value;
        
        // Handle array (checkbox)
        if (Array.isArray(answer)) {
            if (operator === 'equals') return answer.includes(targetValue);
            if (operator === 'not_equals') return !answer.includes(targetValue);
        }
        
        const answerStr = String(answer || '').trim();
        const targetStr = String(targetValue || '').trim();
        
        switch (operator) {
            case 'equals': return answerStr === targetStr;
            case 'not_equals': return answerStr !== targetStr;
            case 'contains': return answerStr.toLowerCase().includes(targetStr.toLowerCase());
            case 'greater_than': return parseFloat(answer) > parseFloat(targetValue);
            case 'less_than': return parseFloat(answer) < parseFloat(targetValue);
            default: return answerStr === targetStr;
        }
    }
    let isSubmitting = false;
    async function getFormStatus(u) {
        try {
            const r = await fetch(`/Form/${u}/status`, { credentials: 'same-origin' });
            if (!r.ok) return null;
            return await r.json();
        } catch (e) { return null; }
    }
    async function postWithRetry(url, init, maxRetry = 2) {
        let attempt = 0;
        let lastErr = null;
        while (attempt <= maxRetry) {
            try {
                const res = await fetch(url, init);
                if ([502, 503, 504].includes(res.status)) {
                    attempt++;
                    if (attempt > maxRetry) return res;
                    await new Promise(rs => setTimeout(rs, 500 * Math.pow(2, attempt)));
                    continue;
                }
                return res;
            } catch (e) {
                lastErr = e;
                attempt++;
                if (attempt > maxRetry) throw e;
                await new Promise(rs => setTimeout(rs, 500 * Math.pow(2, attempt)));
            }
        }
        if (lastErr) throw lastErr;
    }
    document.getElementById('submitBtn').addEventListener('click', async () => {
        if (isSubmitting) return;
        const btn = document.getElementById('submitBtn');
        isSubmitting = true;
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        }
        if (!validateCurrentPage()) {
            isSubmitting = false;
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            return;
        }
        saveCurrentPageAnswers();
        const allAnswers = { ...formAnswers };
        const payloadAnswers = Object.keys(allAnswers).map(k => ({ question_id: k, answer: allAnswers[k] }));
        const formUuid = '{{ isset($formModel) ? ($formModel->Form_uuid) : '' }}';
        if (!formUuid) {
            alert('ไม่พบไอดีแบบสำรวจบนเซิร์ฟเวอร์ — ไม่สามารถส่งข้อมูลได้ (ทดสอบในโหมดตัวอย่าง)');
            isSubmitting = false;
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            return;
        }
        const st = await getFormStatus(formUuid);
        if (st && st.status !== 'active') {
            if (st.reason === 'not_started') {
                alert('แบบประเมินยังไม่เปิดให้ตอบ');
                isSubmitting = false;
                if (btn) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                return;
            }
            alert('แบบประเมินนี้ปิดไม่รับคำตอบแล้ว');
            window.location.href = `/Form/${formUuid}/accept`;
            return;
        }
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        if (csrfToken) headers['X-CSRF-TOKEN'] = csrfToken;
        try {
            const res = await postWithRetry(`/Form/${formUuid}/submit`, {
                method: 'POST',
                headers,
                credentials: 'same-origin',
                body: JSON.stringify({ answers: payloadAnswers })
            });
            const ct = res.headers.get('content-type') || '';
            let data = null;
            if (ct.includes('application/json')) {
                try { data = await res.json(); } catch (_) { data = null; }
            } else {
                try { data = await res.text(); } catch (_) { data = null; }
            }
            if (res.status === 201) {
                const u = (data && data.accept_url) ? data.accept_url : `/Form/${formUuid}/accept`;
                window.location.href = u;
                return;
            }
            if (res.status === 409) {
                const u = (data && data.accept_url) ? data.accept_url : `/Form/${formUuid}/accept`;
                alert((data && data.message) ? data.message : 'แบบประเมินนี้ปิดไม่รับคำตอบแล้ว');
                window.location.href = u;
                return;
            }
            if (res.status === 419) {
                if (data && data.accept_url) {
                    alert((data && data.message) ? data.message : 'คุณได้ทำแบบประเมินนี้แล้ว');
                    window.location.href = data.accept_url;
                    return;
                }
                alert('SESSION / CSRF หมดอายุ — กรุณารีเฟรชหน้าแล้วลองอีกครั้ง');
                return;
            }
            if (res.status === 403) {
                alert('คุณไม่มีสิทธิ์หรือยังไม่ได้ลงทะเบียนสำหรับแบบฟอร์มนี้');
                return;
            }
            if (res.status === 404) {
                alert('ไม่พบแบบฟอร์มนี้');
                return;
            }
            if (res.status === 422) {
                let msg = 'ข้อมูลไม่ถูกต้อง';
                if (data && data.errors) {
                    const keys = Object.keys(data.errors);
                    if (keys.length) msg = data.errors[keys[0]][0] || msg;
                } else if (data && data.message) {
                    msg = data.message;
                }
                alert(msg);
                return;
            }
            if (res.status === 429) {
                alert('ส่งคำขอถี่เกินไป กรุณาลองใหม่ภายหลัง');
                return;
            }
            if (res.status >= 500 && res.status <= 599) {
                alert('เกิดข้อผิดพลาดฝั่งเซิร์ฟเวอร์ (' + res.status + ')');
                return;
            }
            console.error('Submit failed:', res.status, data);
            alert('เกิดข้อผิดพลาดในการส่งข้อมูล (ดูคอนโซลสำหรับรายละเอียด)');
        } catch (err) {
            console.error('Network error submitting form:', err);
            alert('ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ (ตรวจสอบคอนโซลและล็อกของเซิร์ฟเวอร์)');
        } finally {
            isSubmitting = false;
            if (btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        initForm();
    });
</script>
