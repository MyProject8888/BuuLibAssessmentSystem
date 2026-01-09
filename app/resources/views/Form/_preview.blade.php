{{--
    =====================================================================================================
    ไฟล์: _preview.blade.php (หน้าตอบแบบสอบถามจริง)
    =====================================================================================================
    
    คืออะไร:
        หน้าที่ผู้ตอบแบบสอบถามจะเห็นเมื่อเปิดลิงก์แบบสอบถามจริง
        แสดงคำถามทีละหน้า พร้อมปุ่มนำทาง และส่งคำตอบไปเก็บในฐานข้อมูล
    
    ทำไมต้องมี:
        - เป็น "หน้าบ้าน" ที่ผู้ตอบแบบสอบถามจะเห็น
        - รองรับ Skip Logic (ข้ามหน้าตามคำตอบ)
        - รองรับหลายหน้า (multi-page form)
        - ส่งคำตอบไป server เมื่อกด "ส่งแบบสอบถาม"
    
    มาจากไหน:
        - ข้อมูลแบบสอบถาม (surveyData) มาจาก server ผ่านตัวแปร $survey
        - ถ้าไม่มี $survey จะใช้ข้อมูลตัวอย่าง (sample data)
    
    ทำงานอย่างไร:
        1. โหลดข้อมูลแบบสอบถามจาก server
        2. แสดงคำถามหน้าแรก
        3. เมื่อกด "ถัดไป" → ตรวจสอบ Skip Logic → ไปหน้าถัดไป
        4. เมื่อกด "ส่ง" → รวบรวมคำตอบจากทุกหน้า → ส่งไป server
        5. Server บันทึกลงฐานข้อมูล
    
    ส่วนประกอบหลัก:
        - surveyData: ข้อมูลแบบสอบถาม (title, description, pages, elements)
        - formAnswers: เก็บคำตอบจากทุกหน้า
        - pageHistory: ประวัติหน้าที่ผ่านมา (สำหรับปุ่มก่อนหน้า)
        - currentPageIndex: หน้าปัจจุบัน
    =====================================================================================================
--}}

<div class="Form" >
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden survey-shell">
            <!-- แถบสีน้ำเงินด้านบน (ตกแต่ง) -->
            <div class="h-2 bg-blue-600 w-full"></div>
            
            <!-- เนื้อหาแบบสอบถาม -->
            <div class="p-8">
                <!-- ชื่อและคำอธิบายแบบสอบถาม -->
                <h1 id="surveyTitle" class="text-2xl font-bold text-gray-900 mb-2">ชื่อแบบสำรวจ</h1>
                <p id="surveyDesc" class="text-gray-500 mb-8 pb-6 border-b border-gray-100">คำอธิบาย</p>
                
                <!-- พื้นที่แสดงคำถาม -->
                <form id="surveyForm" class="space-y-8">
                    <!-- คำถามจะถูกสร้างด้วย JavaScript -->
                </form>
            </div>
            
            <!-- ส่วนล่าง: ปุ่มนำทาง -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 flex justify-between items-center">
                <span class="text-xs text-gray-400">Powered by BUU Library</span>
                <div class="flex items-center gap-2">
                    <!-- ปุ่มก่อนหน้า: ซ่อนไว้ตอนเริ่ม จะแสดงเมื่อไม่ใช่หน้าแรก -->
                    <button id="prevBtn" type="button"
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-sm hidden">
                        ก่อนหน้า
                    </button>
                    <!-- ปุ่มถัดไป: แสดงเมื่อไม่ใช่หน้าสุดท้าย -->
                    <button id="nextBtn" type="button"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm hidden">
                        ถัดไป
                    </button>
                    <!-- ปุ่มส่ง: แสดงเมื่อเป็นหน้าสุดท้าย -->
                    <button id="submitBtn" type="button"
                        class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm">
                        ส่งแบบสอบถาม
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * ===========================================================================================
     * ส่วนที่ 1: เตรียมข้อมูลแบบสอบถาม
     * ===========================================================================================
     * คืออะไร: โหลดข้อมูลแบบสอบถามจาก server และเตรียมตัวแปรหลัก
     */

    lucide.createIcons();  // เริ่มต้นไอคอน Lucide
    
    // ------------------------------------------------------------------------------------------
    // ข้อมูลแบบสอบถาม
    // มาจากไหน: server ส่งมาผ่านตัวแปร $survey (PHP)
    // ถ้าไม่มี: ใช้ข้อมูลตัวอย่าง (sample data) เพื่อให้ทดสอบได้
    // ------------------------------------------------------------------------------------------
    let surveyData = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};

    // ข้อมูลตัวอย่าง (ใช้เมื่อไม่มีข้อมูลจาก server)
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
    
    // ------------------------------------------------------------------------------------------
    // ตัวแปรควบคุมการทำงาน
    // ------------------------------------------------------------------------------------------
    let currentPageIndex = 0;   // หน้าปัจจุบันที่แสดงอยู่ (เริ่มจาก 0)
    let formAnswers = {};       // เก็บคำตอบจากทุกหน้า (สะสมไว้ก่อนส่ง)
    let pageHistory = [];       // ประวัติหน้าที่ผ่านมา (สำหรับปุ่มก่อนหน้า เมื่อใช้ Skip Logic)
                                // ทำไมต้องมี: Skip Logic อาจข้ามหน้า (เช่น 1 → 5)
                                //             ต้องจำว่ามาจากหน้าไหน เพื่อกลับไปได้ถูก
    
    
    /**
     * ===========================================================================================
     * ส่วนที่ 2: ฟังก์ชันหลัก
     * ===========================================================================================
     */

    /**
     * เริ่มต้นแบบสอบถาม
     * -------------------------------------------------------------------------------------
     * คืออะไร: ตั้งค่าเริ่มต้นและแสดงหน้าแรก
     * ใช้เมื่อไหร่: ตอนโหลดหน้าเว็บ (DOMContentLoaded)
     */
    function initForm() {
        document.getElementById('surveyTitle').textContent = surveyData.title;
        document.getElementById('surveyDesc').textContent = surveyData.description;
        formAnswers = {};  // รีเซ็ตคำตอบ
        renderPage(currentPageIndex);
    }
    
    /**
     * บันทึกคำตอบจากหน้าปัจจุบันลงใน formAnswers
     * -------------------------------------------------------------------------------------
     * คืออะไร: เก็บคำตอบไว้ก่อนเปลี่ยนหน้า (เพราะเมื่อเปลี่ยนหน้า HTML เดิมจะถูกลบ)
     * 
     * ทำไมต้องมี:
     *    - เมื่อเปลี่ยนหน้า innerHTML จะถูกเขียนใหม่ คำตอบที่กรอกไว้จะหาย
     *    - ต้องเก็บไว้ใน formAnswers ก่อน
     *    - ตอนส่งแบบสอบถาม จะใช้ formAnswers ที่รวบรวมจากทุกหน้า
     */
    function saveCurrentPageAnswers() {
        const form = document.getElementById('surveyForm');
        if (!form) return;
        
        const formData = new FormData(form);  // ดึงข้อมูลจากฟอร์ม
        
        for (let [key, value] of formData.entries()) {
            // กรณี checkbox (name ลงท้ายด้วย []) → เก็บเป็น array
            if (key.endsWith('[]')) {
                const cleanKey = key.replace('[]', '');
                if (!formAnswers[cleanKey]) formAnswers[cleanKey] = [];
                // เช็คว่าค่านี้ยังไม่มีใน array (ป้องกันซ้ำ)
                if (!formAnswers[cleanKey].includes(value)) {
                    formAnswers[cleanKey].push(value);
                }
            } else {
                // กรณีทั่วไป → เก็บค่าปกติ
                formAnswers[key] = value;
            }
        }
        
        console.log('Saved answers so far:', formAnswers);
    }
    
    /**
     * วาดคำถามในหน้าที่กำหนด
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้าง HTML แสดงคำถามทั้งหมดในหน้าที่ pageIndex ชี้อยู่
     * 
     * ทำงานอย่างไร:
     *    1. ดึงข้อมูลหน้าจาก surveyData.pages[pageIndex]
     *    2. ล้าง surveyForm
     *    3. วนสร้าง HTML สำหรับแต่ละคำถาม (ตาม type)
     *    4. อัพเดทปุ่มนำทาง
     * 
     * @param {number} pageIndex - index ของหน้าที่ต้องการแสดง
     */
    function renderPage(pageIndex) {
        const surveyForm = document.getElementById('surveyForm');
        const page = surveyData.pages[pageIndex];
        
        if (!page) return;
        
        surveyForm.innerHTML = '';  // ล้างเนื้อหาเดิม
        
        // วาดแต่ละคำถาม
        page.elements.forEach((element, index) => {
            const questionDiv = document.createElement('div');
            questionDiv.className = 'space-y-3';
            questionDiv.innerHTML = renderElement(element, index + 1);  // เลขข้อเริ่มจาก 1
            surveyForm.appendChild(questionDiv);
        });
        
        // อัพเดทปุ่ม ก่อนหน้า/ถัดไป/ส่ง
        updateNavigationButtons();
        
        // เริ่มต้นไอคอน Lucide ใหม่ (เพราะ HTML ถูกสร้างใหม่)
        lucide.createIcons();
        
        // ผูก event listeners (สำหรับ drag & drop ranking)
        attachEventListeners();
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 3: สร้าง HTML สำหรับคำถามแต่ละประเภท
     * ===========================================================================================
     * คืออะไร: แปลงข้อมูลคำถาม (el) เป็น HTML ที่แสดงผลได้
     * 
     * @param {Object} el - ข้อมูลคำถาม
     * @param {number|string} displayNum - เลขข้อที่แสดง (เช่น 1, 2, 3 หรือ 1.1, 1.2)
     */
    function renderElement(el, displayNum) {
        let html = '';
        
        // ----------------------------------------------------------------------------------
        // กรณี displayOnly (แสดงอย่างเดียว ไม่มีช่องตอบ เช่น วิดีโอ, รูปภาพ)
        // ----------------------------------------------------------------------------------
        if (el.displayOnly) {
            // วิดีโอ YouTube
            if (el.type === 'video') {
                const embedUrl = toYouTubeEmbed(el.videoUrl);  // แปลง URL เป็น embed URL
                if (embedUrl) {
                    html += `<div class="aspect-video rounded overflow-hidden border">
                        <iframe src="${embedUrl}" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>`;
                }
            } 
            // รูปภาพ (แสดงอย่างเดียว)
            else if (el.type === 'image' && el.options && el.options.length) {
                html += `<div class="space-y-2">`;
                el.options.forEach(src => {
                    html += `<img src="${src}" alt="" class="w-full rounded border">`;
                });
                html += `</div>`;
            }
            return html;
        }
        
        // ----------------------------------------------------------------------------------
        // ส่วนหัวคำถาม (เลขข้อ + ชื่อคำถาม + เครื่องหมาย * ถ้าจำเป็น)
        // ----------------------------------------------------------------------------------
        html += `<div class="flex items-baseline gap-2 mb-3">
            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500 flex-shrink-0">${displayNum}</span>
            <label class="text-gray-900 font-medium">${el.label}${el.required ? '<span class="required-asterisk">*</span>' : ''}</label>
        </div>`;
        
        // คำอธิบายเพิ่มเติม (placeholder)
        if (el.placeholder) {
            html += `<p class="text-sm text-gray-500 mb-3 ml-8">${el.placeholder}</p>`;
        }
        
        // ----------------------------------------------------------------------------------
        // สร้าง input ตามประเภทคำถาม
        // ทำไมต้องแยก switch case: แต่ละประเภทมี HTML ที่แตกต่างกันมาก
        // ----------------------------------------------------------------------------------
        html += `<div class="ml-8">`;  // เยื้องให้ตรงกับหัวข้อ
        
        switch(el.type) {
            // คำถามแบบพิมพ์ข้อความสั้น
            case 'text':
                html += `<input type="text" name="${el.id}" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''}>`;
                break;
            
            // คำถามแบบพิมพ์ข้อความยาว
            case 'textarea':
                html += `<textarea name="${el.id}" rows="4" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''}></textarea>`;
                break;
            
            // คำถามแบบ radio (เลือกได้ 1 อัน)
            // สำคัญ: ใส่ value="${opt}" เพื่อให้ Skip Logic อ่านค่าได้
            case 'radio':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="radio-option" onclick="selectRadio('${el.id}', ${i})">
                        <div class="radio-circle" data-radio="${el.id}-${i}"></div>
                        <span class="text-gray-700">${opt}</span>
                        <input type="radio" name="${el.id}" value="${opt}" class="hidden" ${el.required ? 'required' : ''}>
                    </div>`;
                });
                html += `</div>`;
                break;
            
            // คำถามแบบ checkbox (เลือกได้หลายอัน)
            // name ลงท้ายด้วย [] เพื่อให้ส่งเป็น array
            case 'checkbox':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="checkbox-option" onclick="toggleCheckbox('${el.id}', ${i})">
                        <div class="checkbox-square" data-checkbox="${el.id}-${i}"></div>
                        <span class="text-gray-700">${opt}</span>
                        <input type="checkbox" name="${el.id}[]" value="${opt}" class="hidden">
                    </div>`;
                });
                html += `</div>`;
                break;
            
            // คำถามแบบให้คะแนน (rating)
            // ใช้ปุ่มกลมแทน radio ธรรมดา เก็บค่าใน hidden input
            case 'rating':
                html += `<div class="flex items-center justify-center gap-3 py-4">`;
                const startVal = el.start || 1;
                const maxVal = el.max || (startVal + 4);
                for (let i = startVal; i <= maxVal; i++) {
                    html += `<button type="button" class="rating-button" onclick="selectRating('${el.id}', ${i})" data-rating="${el.id}-${i}">
                        ${i}
                    </button>`;
                }
                html += `</div>
                <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                break;
            
            // คำถามแบบ slider (เลื่อนค่า)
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
            
            // คำถามแบบ dropdown (เลือกได้ 1 อัน)
            case 'select':
                html += `<select name="${el.id}" class="form-control" ${el.required ? 'required' : ''}>
                    <option value="">กรุณาเลือก...</option>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
            
            // คำถามแบบ dropdown (เลือกได้หลายอัน)
            case 'multiselect':
                html += `<select name="${el.id}[]" class="form-control" multiple ${el.required ? 'required' : ''}>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
            
            // คำถามแบบ ใช่/ไม่ใช่ (boolean)
            case 'boolean':
                html += `<div class="flex items-center gap-6">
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
            
            // คำถามแบบอัพโหลดไฟล์
            case 'file':
                html += `<div class="file-upload-area" onclick="document.getElementById('file-${el.id}').click()">
                    <i data-lucide="upload-cloud" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
                    <p class="text-gray-500">คลิกเพื่ออัปโหลดไฟล์</p>
                    <input type="file" id="file-${el.id}" name="${el.id}" class="hidden" ${el.required ? 'required' : ''}>
                </div>`;
                break;
            
            // คำถามแบบเลือกรูปภาพ
            case 'image':
                if (el.options && el.options.length) {
                    html += `<div class="image-picker-grid">`;
                    el.options.forEach((src, i) => {
                        html += `<div class="image-option" onclick="selectImage('${el.id}', ${i})" data-image="${el.id}-${i}">
                            <img src="${src}" alt="Option ${i + 1}">
                        </div>`;
                    });
                    html += `</div>
                    <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                }
                break;
            
            // คำถามแบบจัดลำดับ (ranking) - ลากได้
            case 'ranking':
                html += `<div id="ranking-${el.id}" class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="ranking-item" draggable="true" data-rank-id="${i}">
                        <i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i>
                        <span class="text-gray-700 flex-1">${opt}</span>
                    </div>`;
                });
                html += `</div>
                <input type="hidden" name="${el.id}" ${el.required ? 'required' : ''}>`;
                break;
            
            // คำถามแบบ panel dynamic (กลุ่มคำถามที่ทำซ้ำได้)
            // ตัวอย่าง: "กรุณากรอกข้อมูลสมาชิกในครอบครัว" (ซ้ำได้หลายคน)
            case 'paneldynamic':
                const panelCount = el.panelCount || 1;  // จำนวน panel ที่จะแสดง
                for (let pi = 0; pi < panelCount; pi++) {
                    html += `<div class="p-4 bg-gray-50 rounded border border-gray-200 mb-4">
                        <div class="text-sm text-gray-600 font-medium mb-4">ชุดที่ ${pi + 1}</div>
                        <div class="space-y-4">`;
                    
                    // วาดคำถามย่อยในแต่ละ panel
                    (el.templateElements || []).forEach((child, ci) => {
                            if (!child.displayOnly) {
                                const childId = `${el.id}_${pi}_${child.id}`;  // สร้าง id ที่ไม่ซ้ำกัน
                                html += renderPanelElement(child, childId, displayNum, ci + 1);
                        }
                    });
                    
                    html += `</div></div>`;
                }
                break;
        }
        
        html += `</div>`;  // ปิด div ที่เยื้องไว้
        
        return html;
    }
    
    /**
     * วาดคำถามภายใน Panel Dynamic
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้าง HTML สำหรับคำถามย่อยใน panel
     * ทำไมต้องมีฟังก์ชันแยก: เพื่อจัดการ id และ numbering ที่ซับซ้อนขึ้น
     * 
     * @param {Object} el - ข้อมูลคำถามย่อย
     * @param {string} id - id ที่สร้างใหม่ (รวม parent id + panel index + child id)
     * @param {number} panelNum - เลขข้อของ panel หลัก
     * @param {number} childNum - เลขข้อย่อย
     */
    function renderPanelElement(el, id, panelNum, childNum) {
        const copy = Object.assign({}, el);
        copy.id = id;  // ใช้ id ใหม่ที่ไม่ซ้ำกัน
        const displayNum = `${panelNum}.${childNum}`;  // เลขข้อแบบ "1.1", "1.2"
        return renderElement(copy, displayNum);  // ใช้ฟังก์ชัน renderElement เดิม

        // Placeholder/description (same spacing as top-level)
        if (el.placeholder) {
            html += `<p class="text-sm text-gray-500 mb-3 ml-8">${el.placeholder}</p>`;
        }

        // Inputs container (align with top-level inputs)
        html += `<div class="ml-8">`;
        switch(el.type) {
            case 'text':
                html += `<input type="text" name="${id}" class="form-control" placeholder="${el.placeholder || ''}" ${el.required ? 'required' : ''}>`;
                break;

            case 'textarea':
                html += `<textarea name="${id}" rows="3" class="form-control" placeholder="${el.placeholder || ''}" ${el.required ? 'required' : ''}></textarea>`;
                break;

            case 'select':
                html += `<select name="${id}" class="form-control" ${el.required ? 'required' : ''}>
                    <option value="">กรุณาเลือก...</option>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;

            case 'radio':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="radio-option" onclick="selectRadio('${id}', ${i})">
                        <div class="radio-circle" data-radio="${id}-${i}"></div>
                        <span class="text-gray-700">${opt}</span>
                        <input type="radio" name="${id}" value="${opt}" class="hidden" ${el.required ? 'required' : ''}>
                    </div>`;
                });
                html += `</div>`;
                break;

            case 'checkbox':
                html += `<div class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="checkbox-option" onclick="toggleCheckbox('${id}', ${i})">
                        <div class="checkbox-square" data-checkbox="${id}-${i}"></div>
                        <span class="text-gray-700">${opt}</span>
                        <input type="checkbox" name="${id}[]" value="${opt}" class="hidden">
                    </div>`;
                });
                html += `</div>`;
                break;

            case 'rating':
                html += `<div class="flex items-center justify-center gap-3 py-4">`;
                for (let i = 1; i <= (el.max || 5); i++) {
                    html += `<button type="button" class="rating-button" onclick="selectRating('${id}', ${i})" data-rating="${id}-${i}">
                        ${i}
                    </button>`;
                }
                html += `</div>
                <input type="hidden" name="${id}" ${el.required ? 'required' : ''}>`;
                break;

            case 'multiselect':
                html += `<select name="${id}[]" class="form-control" multiple ${el.required ? 'required' : ''}>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;

            case 'boolean':
                html += `<div class="flex items-center gap-6">
                    <div class="radio-option" onclick="selectRadio('${id}', 0)">
                        <div class="radio-circle" data-radio="${id}-0"></div>
                        <span>${el.trueLabel || 'ใช่'}</span>
                        <input type="radio" name="${id}" value="true" class="hidden" ${el.required ? 'required' : ''}>
                    </div>
                    <div class="radio-option" onclick="selectRadio('${id}', 1)">
                        <div class="radio-circle" data-radio="${id}-1"></div>
                        <span>${el.falseLabel || 'ไม่ใช่'}</span>
                        <input type="radio" name="${id}" value="false" class="hidden" ${el.required ? 'required' : ''}>
                    </div>
                </div>`;
                break;

            case 'file':
                html += `<div class="file-upload-area" onclick="document.getElementById('file-${id}').click()">
                    <i data-lucide="upload-cloud" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
                    <p class="text-gray-500">คลิกเพื่ออัปโหลดไฟล์</p>
                    <input type="file" id="file-${id}" name="${id}" class="hidden" ${el.required ? 'required' : ''}>
                </div>`;
                break;

            case 'image':
                if (el.options && el.options.length) {
                    html += `<div class="image-picker-grid">`;
                    el.options.forEach((src, i) => {
                        html += `<div class="image-option" onclick="selectImage('${id}', ${i})" data-image="${id}-${i}">
                            <img src="${src}" alt="Option ${i + 1}">
                        </div>`;
                    });
                    html += `</div>
                    <input type="hidden" name="${id}" ${el.required ? 'required' : ''}>`;
                }
                break;

            case 'ranking':
                html += `<div id="ranking-${id}" class="space-y-2">`;
                (el.options || []).forEach((opt, i) => {
                    html += `<div class="ranking-item" draggable="true" data-rank-id="${i}">
                        <i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i>
                        <span class="text-gray-700 flex-1">${opt}</span>
                    </div>`;
                });
                html += `</div>
                <input type="hidden" name="${id}" ${el.required ? 'required' : ''}>`;
                break;

            case 'paneldynamic':
                // nested panels: render instances similar to outer panels
                const nestedCount = el.panelCount || 1;
                for (let pi = 0; pi < nestedCount; pi++) {
                    html += `<div class="p-4 bg-gray-50 rounded border border-gray-200 mb-4">
                        <div class="text-sm text-gray-600 font-medium mb-4">ชุดที่ ${pi + 1}</div>
                        <div class="space-y-4">`;

                    (el.templateElements || []).forEach((child, ci) => {
                        const childId = `${id}_${pi}_${child.id}`;
                        html += renderPanelElement(child, childId, pi + 1, ci + 1);
                    });

                    html += `</div></div>`;
                }
                break;
        }
        
        // close inputs container and outer wrapper
        html += `</div></div>`;
        return html;
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 4: Event Handlers สำหรับ input พิเศษ
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันที่จัดการการคลิก/เลือกของ input ที่มี UI พิเศษ
     * ทำไมต้องมี: radio, checkbox, rating ใช้ div แทน input ธรรมดา เพื่อให้สวยกว่า
     *             ต้องมี JavaScript มาจัดการการคลิก
     */

    /**
     * เลือก radio option
     * -------------------------------------------------------------------------------------
     * ทำงานอย่างไร:
     *    1. ลบ class 'checked' จากทุก radio ในกลุ่มเดียวกัน
     *    2. เพิ่ม class 'checked' ให้ตัวที่ถูกเลือก
     *    3. ตั้งค่า checked ให้ hidden input
     */
    function selectRadio(name, index) {
        // ลบ highlight จากทุกตัวเลือกในกลุ่มนี้
        document.querySelectorAll(`[data-radio^="${name}-"]`).forEach(circle => {
            circle.classList.remove('checked');
        });
        
        // เพิ่ม highlight ให้ตัวที่ถูกเลือก
        const circle = document.querySelector(`[data-radio="${name}-${index}"]`);
        if (circle) circle.classList.add('checked');
        
        // ตั้งค่า hidden radio input
        const inputs = document.querySelectorAll(`input[name="${name}"]`);
        if (inputs[index]) inputs[index].checked = true;
    }
    
    /**
     * toggle checkbox option (เลือก/ยกเลิก)
     * -------------------------------------------------------------------------------------
     * ทำงานอย่างไร: สลับสถานะ checked ของ checkbox
     */
    function toggleCheckbox(name, index) {
        const square = document.querySelector(`[data-checkbox="${name}-${index}"]`);
        const input = document.querySelectorAll(`input[name="${name}[]"]`)[index];
        
        if (square && input) {
            square.classList.toggle('checked');  // สลับ class
            input.checked = !input.checked;      // สลับสถานะ
        }
    }
    
    /**
     * เลือกคะแนน rating
     * -------------------------------------------------------------------------------------
     * ทำงานอย่างไร:
     *    1. ลบ class 'selected' จากทุกปุ่มในกลุ่มนี้
     *    2. เพิ่ม class 'selected' ให้ปุ่มที่ถูกเลือก
     *    3. ตั้งค่า hidden input เป็นค่าที่เลือก
     */
    function selectRating(name, value) {
        // ลบ highlight จากทุกปุ่ม
        document.querySelectorAll(`[data-rating^="${name}-"]`).forEach(btn => {
            btn.classList.remove('selected');
        });
        
        // เพิ่ม highlight ให้ปุ่มที่ถูกเลือก
        const btn = document.querySelector(`[data-rating="${name}-${value}"]`);
        if (btn) btn.classList.add('selected');
        
        // ตั้งค่า hidden input
        const input = document.querySelector(`input[name="${name}"]`);
        if (input) input.value = value;
    }
    
    /**
     * อัพเดทค่าที่แสดงของ slider
     */
    function updateSliderValue(name, value) {
        const display = document.getElementById(`slider-value-${name}`);
        if (display) display.textContent = value;
    }
    
    /**
     * เลือกรูปภาพ
     * -------------------------------------------------------------------------------------
     * ทำงานอย่างไร: คล้ายกับ selectRadio แต่ใช้กับรูปภาพ
     */
    function selectImage(name, index) {
        // ลบ highlight จากทุกรูป
        document.querySelectorAll(`[data-image^="${name}-"]`).forEach(img => {
            img.classList.remove('selected');
        });
        
        // เพิ่ม highlight ให้รูปที่ถูกเลือก
        const img = document.querySelector(`[data-image="${name}-${index}"]`);
        if (img) img.classList.add('selected');
        
        // ตั้งค่า hidden input
        const input = document.querySelector(`input[name="${name}"]`);
        if (input) input.value = index;
    }
    
    /**
     * ===========================================================================================
     * ส่วนที่ 5: Drag & Drop สำหรับ Ranking
     * ===========================================================================================
     * คืออะไร: ทำให้ผู้ใช้ลากจัดลำดับรายการได้
     * ทำไมต้องมี: คำถามแบบ ranking ต้องให้ลากจัดลำดับได้
     */

    /**
     * ผูก event listeners สำหรับ ranking items
     */
    function attachEventListeners() {
        // หา ranking containers ทั้งหมด
        document.querySelectorAll('[id^="ranking-"]').forEach(container => {
            const items = container.querySelectorAll('.ranking-item');
            items.forEach(item => {
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragover', handleDragOver);
                item.addEventListener('drop', handleDrop);
                item.addEventListener('dragend', handleDragEnd);
            });
        });
    }
    
    let draggedItem = null;  // เก็บ item ที่กำลังลากอยู่
    
    // เมื่อเริ่มลาก
    function handleDragStart(e) {
        draggedItem = this;
        this.classList.add('dragging');
    }
    
    // เมื่อลากผ่าน (ต้อง preventDefault เพื่อให้ drop ได้)
    function handleDragOver(e) {
        e.preventDefault();
    }
    
    // เมื่อวาง (drop) - สลับตำแหน่ง
    function handleDrop(e) {
        e.preventDefault();
        if (draggedItem !== this) {
            const parent = this.parentNode;
            const draggedIndex = Array.from(parent.children).indexOf(draggedItem);
            const targetIndex = Array.from(parent.children).indexOf(this);
            
            // สลับตำแหน่ง item
            if (draggedIndex < targetIndex) {
                parent.insertBefore(draggedItem, this.nextSibling);
            } else {
                parent.insertBefore(draggedItem, this);
            }
        }
    }
    
    // เมื่อเลิกลาก
    function handleDragEnd(e) {
        this.classList.remove('dragging');
    }
    
    /**
     * แปลง URL YouTube เป็น embed URL
     * -------------------------------------------------------------------------------------
     * ตัวอย่าง:
     *    "https://www.youtube.com/watch?v=abc123" → "https://www.youtube.com/embed/abc123"
     *    "https://youtu.be/abc123" → "https://www.youtube.com/embed/abc123"
     */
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
    
    /**
     * ===========================================================================================
     * ส่วนที่ 6: ระบบนำทาง (Navigation)
     * ===========================================================================================
     * คืออะไร: ควบคุมปุ่ม ก่อนหน้า/ถัดไป/ส่ง และการเปลี่ยนหน้า
     */

    /**
     * อัพเดทปุ่มนำทางตามหน้าปัจจุบัน
     * -------------------------------------------------------------------------------------
     * ทำงานอย่างไร:
     *    - ปุ่มก่อนหน้า: แสดงเมื่อมี history (กลับได้)
     *    - ปุ่มถัดไป: แสดงเมื่อไม่ใช่หน้าสุดท้าย
     *    - ปุ่มส่ง: แสดงเมื่อเป็นหน้าสุดท้าย
     */
    function updateNavigationButtons() {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');
        const pagesCount = surveyData.pages.length;
        
        // แสดงปุ่มก่อนหน้าถ้ามี history (รองรับ skip logic)
        // ทำไมใช้ history: เพราะ skip logic อาจข้ามหน้า ถ้าใช้ pageIndex > 0 จะไม่ถูกต้อง
        if (pageHistory.length > 0) {
            prevBtn.classList.remove('hidden');
        } else {
            prevBtn.classList.add('hidden');
        }
        
        // แสดงปุ่มถัดไป/ส่ง ตามว่าเป็นหน้าสุดท้ายหรือไม่
        if (currentPageIndex < pagesCount - 1) {
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else {
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        }
    }
    
    // ------------------------------------------------------------------------------------------
    // Event Listener: ปุ่มก่อนหน้า
    // ทำงานอย่างไร: ใช้ history stack กลับไปหน้าที่มาจริงๆ (ไม่ใช่แค่ -1)
    // ------------------------------------------------------------------------------------------
    document.getElementById('prevBtn').addEventListener('click', () => {
        // บันทึกคำตอบหน้าปัจจุบันก่อน
        saveCurrentPageAnswers();
        
        // ใช้ history เพื่อกลับไปหน้าที่มาจริงๆ (รองรับ skip logic)
        if (pageHistory.length > 0) {
            currentPageIndex = pageHistory.pop();  // ดึงหน้าสุดท้ายจาก history
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });  // เลื่อนขึ้นบนสุด
        }
    });
    
    // ------------------------------------------------------------------------------------------
    // Event Listener: ปุ่มถัดไป (พร้อม Skip Logic)
    // ทำงานอย่างไร:
    //    1. ตรวจสอบ validation
    //    2. บันทึกคำตอบ
    //    3. เช็ค Skip Logic → ถ้าตรงเงื่อนไข → ข้ามไปหน้าที่กำหนด
    //    4. ถ้าไม่ตรง → ไปหน้าถัดไปตามปกติ
    // ------------------------------------------------------------------------------------------
    document.getElementById('nextBtn').addEventListener('click', () => {
        // ตรวจสอบ validation ก่อนไปหน้าถัดไป
        const form = document.getElementById('surveyForm');
        if (!form.checkValidity()) {
            form.reportValidity();  // แสดงข้อความ error
            return;
        }
        
        // บันทึกคำตอบหน้าปัจจุบันก่อนเปลี่ยนหน้า
        saveCurrentPageAnswers();
        
        const currentPageBeforeMove = currentPageIndex;
        
        // ตรวจสอบ Skip Logic
        const skipTarget = evaluateSkipLogicForPage(currentPageIndex);
        
        // กรณี: ข้ามไปส่งแบบสอบถามเลย
        if (skipTarget === '__submit__') {
            document.getElementById('submitBtn').click();
            return;
        }
        
        // กรณี: ข้ามไปหน้าที่กำหนด
        if (typeof skipTarget === 'number' && skipTarget >= 0 && skipTarget < surveyData.pages.length) {
            pageHistory.push(currentPageBeforeMove);  // บันทึก history
            currentPageIndex = skipTarget;
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        
        // กรณีปกติ: ไปหน้าถัดไป (+1)
        if (currentPageIndex < surveyData.pages.length - 1) {
            pageHistory.push(currentPageBeforeMove);
            currentPageIndex++;
            renderPage(currentPageIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
    
    /**
     * ===========================================================================================
     * ส่วนที่ 7: Skip Logic Functions
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันสำหรับตรวจสอบเงื่อนไข Skip Logic และหาหน้าถัดไป
     * 
     * ทำงานอย่างไร:
     *    1. ดึงคำตอบจากหน้าปัจจุบัน
     *    2. เช็คแต่ละคำถามว่ามีเงื่อนไข Skip Logic ไหม
     *    3. ถ้าคำตอบตรงกับเงื่อนไข → คืนค่าหน้าเป้าหมาย
     */

    /**
     * รวบรวมคำตอบจากหน้าปัจจุบัน
     * -------------------------------------------------------------------------------------
     * คืออะไร: ดึงค่าที่ผู้ใช้เลือกในหน้าปัจจุบัน
     * @returns {Object} - object เก็บคู่ { questionId: answer }
     */
    function collectCurrentPageAnswers() {
        const answers = {};
        const form = document.getElementById('surveyForm');
        if (!form) return answers;
        
        // ดึงคำตอบจาก radio
        form.querySelectorAll('input[type="radio"]:checked').forEach(input => {
            if (input.name) answers[input.name] = input.value;
        });
        
        // ดึงคำตอบจาก select
        form.querySelectorAll('select').forEach(select => {
            if (select.name && select.value) {
                answers[select.name.replace('[]', '')] = select.value;
            }
        });
        
        // ดึงคำตอบจาก checkbox (เก็บเป็น array)
        const checkboxGroups = {};
        form.querySelectorAll('input[type="checkbox"]:checked').forEach(input => {
            const name = input.name.replace('[]', '');
            if (!checkboxGroups[name]) checkboxGroups[name] = [];
            checkboxGroups[name].push(input.value);
        });
        Object.assign(answers, checkboxGroups);
        
        // ดึงคำตอบจาก hidden inputs (rating, image selection)
        form.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (input.name && input.value) {
                answers[input.name] = input.value;
            }
        });
        
        return answers;
    }
    
    /**
     * ประเมิน Skip Logic สำหรับหน้าปัจจุบัน
     * -------------------------------------------------------------------------------------
     * คืออะไร: ตรวจสอบว่าคำตอบตรงกับเงื่อนไข Skip Logic ข้อไหนไหม
     * 
     * @param {number} pageIndex - index หน้าที่ต้องการตรวจสอบ
     * @returns {number|string|null}
     *    - ตัวเลข: index หน้าที่ต้องข้ามไป
     *    - '__submit__': ข้ามไปส่งแบบสอบถามเลย
     *    - null: ไม่ตรงเงื่อนไขใด ให้ไปหน้าถัดไปตามปกติ
     */
    function evaluateSkipLogicForPage(pageIndex) {
        const page = surveyData.pages[pageIndex];
        if (!page || !page.elements) return null;
        
        const answers = collectCurrentPageAnswers();
        console.log('Skip Logic - Collected answers:', answers);
        
        // เช็คแต่ละคำถามในหน้านี้
        for (const el of page.elements) {
            // ข้ามคำถามที่ไม่มีเงื่อนไข Skip Logic
            if (!el.skipRules || el.skipRules.length === 0) continue;
            
            const answer = answers[el.id] || answers[el.name];
            console.log('Checking skip rules for element:', el.id, 'answer:', answer);
            
            // ข้ามถ้าไม่มีคำตอบ
            if (answer === undefined || answer === '') continue;
            
            // เช็คแต่ละเงื่อนไข
            for (const rule of el.skipRules) {
                if (!rule.condition || !rule.targetPageId) continue;
                
                const conditionMet = evaluateCondition(rule.condition, answer);
                console.log('Rule:', rule, 'Condition met:', conditionMet);
                
                if (conditionMet) {
                    // กรณี: ข้ามไปส่งเลย
                    if (rule.targetPageId === '__submit__') {
                        return '__submit__';
                    }
                    
                    // กรณี: ข้ามไปหน้าที่กำหนด (targetPageId เป็น index string)
                    const targetIndex = parseInt(rule.targetPageId, 10);
                    if (!isNaN(targetIndex) && targetIndex >= 0 && targetIndex < surveyData.pages.length) {
                        return targetIndex;
                    }
                }
            }
        }
        
        return null;  // ไม่ตรงเงื่อนไขใด
    }
    
    /**
     * เปรียบเทียบคำตอบกับเงื่อนไข
     * -------------------------------------------------------------------------------------
     * คืออะไร: ตรวจสอบว่าคำตอบตรงกับค่าที่กำหนดไหม ตาม operator
     * 
     * Operators ที่รองรับ:
     *    - equals: เท่ากับ
     *    - not_equals: ไม่เท่ากับ
     *    - contains: มีคำนี้อยู่ในคำตอบ
     *    - greater_than: มากกว่า (สำหรับตัวเลข)
     *    - less_than: น้อยกว่า (สำหรับตัวเลข)
     */
    function evaluateCondition(condition, answer) {
        const operator = condition.operator || 'equals';
        const targetValue = condition.value;
        
        // กรณี checkbox (คำตอบเป็น array)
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
    
    /**
     * ===========================================================================================
     * ส่วนที่ 8: ส่งแบบสอบถาม (Submit)
     * ===========================================================================================
     * คืออะไร: รวบรวมคำตอบจากทุกหน้าและส่งไป server
     * 
     * ทำงานอย่างไร:
     *    1. ตรวจสอบ validation
     *    2. รวบรวมคำตอบจากทุกหน้า (formAnswers)
     *    3. แปลงเป็น format ที่ server ต้องการ
     *    4. ส่งไป server ผ่าน fetch API
     *    5. แสดงผลลัพธ์และ redirect
     */
    document.getElementById('submitBtn').addEventListener('click', () => {
        const form = document.getElementById('surveyForm');
        
        // ตรวจสอบ validation
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // บันทึกคำตอบหน้าปัจจุบัน (หน้าสุดท้าย)
        saveCurrentPageAnswers();
        
        // ใช้ formAnswers ที่เก็บคำตอบจากทุกหน้า
        const allAnswers = { ...formAnswers };
        
        console.log('Form submitted with all answers:', allAnswers);

        // แปลงเป็น format ที่ controller รับ: array ของ { question_id, answer }
        const payloadAnswers = Object.keys(allAnswers).map(k => ({ question_id: k, answer: allAnswers[k] }));

        // ดึง form uuid จาก server (ต้องมีเพื่อบันทึกลงฐานข้อมูล)
        const formUuid = '{{ isset($formModel) ? ($formModel->Form_uuid) : '' }}';
        if (!formUuid) {
            alert('ไม่พบไอดีแบบสำรวจบนเซิร์ฟเวอร์ — ไม่สามารถส่งข้อมูลได้ (ทดสอบในโหมดตัวอย่าง)');
            return;
        }

        // ดึง CSRF token (สำหรับความปลอดภัย)
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

        // ส่งข้อมูลไป server
        fetch(`/Form/${formUuid}/submit`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
            },
            credentials: 'same-origin',
            body: JSON.stringify({ answers: payloadAnswers })
        })
        .then(async res => {
            if (res.status === 201) {
                // สำเร็จ!
                const data = await res.json();
                alert('ขอบคุณสำหรับการตอบแบบสอบถาม!\nID การตอบ: ' + (data.response_id || '-'));
                // Redirect ไปหน้าขอบคุณ
                window.location.href = `/Form/${formUuid}/accept`;
            } else if (res.status === 419) {
                // CSRF token หมดอายุ
                alert('SESSION / CSRF หมดอายุ — กรุณารีเฟรชหน้าแล้วลองอีกครั้ง');
            } else if (res.status === 302) {
                // ยังไม่ได้ล็อกอิน
                alert('ยังไม่ได้ล็อกอิน — ระบบถูกเปลี่ยนเส้นทางไปที่หน้าเข้าสู่ระบบ');
            } else {
                // error อื่นๆ
                const err = await res.text();
                console.error('Submit failed:', res.status, err);
                alert('เกิดข้อผิดพลาดในการส่งข้อมูล (ดูคอนโซลสำหรับรายละเอียด)');
            }
        })
        .catch(err => {
            // Network error
            console.error('Network error submitting form:', err);
            alert('ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ (ตรวจสอบคอนโซลและล็อกของเซิร์ฟเวอร์)');
        });
    });
    
    /**
     * ===========================================================================================
     * ส่วนที่ 9: เริ่มต้นเมื่อโหลดหน้าเว็บ
     * ===========================================================================================
     */
    document.addEventListener('DOMContentLoaded', () => {
        initForm();  // เริ่มต้นแบบสอบถาม
    });
</script>
