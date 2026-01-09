{{--
    =====================================================================================================
    ไฟล์: preview-logic.blade.php (Preview Logic Module)
    =====================================================================================================
    
    คืออะไร:
        ระบบ "Preview" หรือ "ดูตัวอย่าง" แบบสอบถามก่อนเผยแพร่
        แสดงทีละหน้า (paginated) เหมือนตอนที่ผู้ตอบจะเห็นจริงๆ
    
    ทำไมต้องมี:
        - ให้ผู้สร้างฟอร์มเห็นหน้าตาแบบสอบถามก่อนเผยแพร่
        - ทดสอบว่า Skip Logic ทำงานถูกต้องหรือไม่
        - ตรวจสอบว่าคำถามและตัวเลือกแสดงผลสวยงาม
    
    มาจากไหน:
        - เรียกใช้เมื่อกดปุ่ม "ดูตัวอย่าง" ในหน้าสร้างฟอร์ม
        - ดึงข้อมูลจาก state (ตัวแปรที่เก็บโครงสร้างแบบสอบถาม)
    
    ทำงานอย่างไร:
        1. เปิด Modal (หน้าต่างลอย) แสดงแบบสอบถาม
        2. แสดงทีละหน้า พร้อมปุ่ม ก่อนหน้า/ถัดไป
        3. เมื่อกด "ถัดไป" ระบบจะตรวจสอบ Skip Logic และข้ามไปหน้าที่เหมาะสม
        4. บันทึก history เพื่อให้ปุ่ม "ก่อนหน้า" กลับไปหน้าที่มาจริงๆ
    
    ส่วนประกอบหลัก:
        - getPreviewPages(): ดึงรายการหน้าทั้งหมด
        - renderPreviewPage(): วาดหน้า Preview ปัจจุบัน
        - ปุ่ม Next: ตรวจสอบ Skip Logic → ข้ามหน้า
        - ปุ่ม Prev: ใช้ history กลับหน้าที่มา
        - pageHistory: เก็บประวัติหน้าที่ผ่านมา
    =====================================================================================================
--}}

<script>
    /**
     * ===========================================================================================
     * ส่วนที่ 1: ตัวแปรหลัก
     * ===========================================================================================
     * คืออะไร: องค์ประกอบหน้าจอและตัวแปรสำหรับควบคุม Preview
     */

    // ------------------------------------------------------------------------------------------
    // องค์ประกอบ Modal Preview
    // มาจากไหน: ไฟล์ preview-modal.blade.php
    // ------------------------------------------------------------------------------------------
    const previewModal = document.getElementById('previewModal');        // กล่อง Modal ทั้งหมด
    const previewPrevBtn = document.getElementById('previewPrevBtn');    // ปุ่ม "ก่อนหน้า"
    const previewNextBtn = document.getElementById('previewNextBtn');    // ปุ่ม "ถัดไป"
    const previewSubmitBtn = document.getElementById('previewSubmitBtn');// ปุ่ม "ส่ง" (แสดงเมื่อถึงหน้าสุดท้าย)

    /**
     * ดึงรายการหน้าทั้งหมดสำหรับ Preview
     * -------------------------------------------------------------------------------------
     * คืออะไร: แปลงข้อมูลจาก state ให้อยู่ในรูปแบบที่ Preview ใช้ได้
     * 
     * ทำไมต้องแยก:
     *    - ถ้ามีหลายหน้า (state.pages) → ใช้หน้าเหล่านั้น
     *    - ถ้าไม่มีหน้า (แบบเก่า) → สร้างหน้าเดียวจาก state.elements
     * 
     * @returns {Array} รายการหน้า แต่ละหน้ามี { name, elements }
     */
    function getPreviewPages() {
        // กรณีมีหลายหน้า
        if (state.pages && state.pages.length) return state.pages.map(p => ({
            name: p.title || p.name || 'page',
            elements: p.elements || []
        }));
        // กรณีไม่มีหน้า (backward compatible)
        return [{
            name: document.getElementById('surveyTitle').value || 'page1',
            elements: state.elements || []
        }];
    }

    // ------------------------------------------------------------------------------------------
    // ตัวแปรควบคุมการแสดงผล
    // ------------------------------------------------------------------------------------------
    let previewIndex = 0;      // หน้าปัจจุบันที่แสดงอยู่ (เริ่มจาก 0)
    let pageHistory = [];      // ประวัติหน้าที่ผ่านมา (เก็บเป็น stack เพื่อให้กดกลับได้)
                               // ทำไมต้องมี: Skip Logic อาจข้ามหน้า (เช่น 1 → 5)
                               //             ต้องจำว่ามาจากหน้าไหน เพื่อกลับไปได้ถูก


    /**
     * ===========================================================================================
     * ส่วนที่ 2: วาดหน้า Preview (renderPreviewPage)
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันหลักที่สร้าง HTML แสดงคำถามในหน้าปัจจุบัน
     */

    /**
     * วาดหน้า Preview ปัจจุบัน
     * -------------------------------------------------------------------------------------
     * คืออะไร: สร้าง HTML แสดงคำถามทั้งหมดในหน้าที่ previewIndex ชี้อยู่
     * 
     * ทำงานอย่างไร:
     *    1. ดึงข้อมูลหน้าปัจจุบัน
     *    2. ล้าง form และใส่ชื่อหน้า
     *    3. วนสร้าง HTML สำหรับแต่ละคำถาม (ตาม type)
     *    4. อัพเดทปุ่ม ก่อนหน้า/ถัดไป/ส่ง
     */
    function renderPreviewPage() {
        const pages = getPreviewPages();
        const page = pages[previewIndex] || {
            elements: []
        };
        
        // ตั้งค่าหัวข้อและคำอธิบาย
        document.getElementById('previewTitle').textContent = document.getElementById('surveyTitle').value;
        document.getElementById('previewDesc').textContent = document.getElementById('surveyDesc').value;
        
        const form = document.getElementById('previewForm');
        form.innerHTML = '';  // ล้างเนื้อหาเดิม

        // หัวข้อหน้า
        const ph = document.createElement('div');
        ph.className = 'mb-4';
        ph.innerHTML =
            `<h3 class="font-semibold text-gray-700 mb-2">${page.name || 'หน้าที่ ' + (previewIndex+1)}</h3>`;
        form.appendChild(ph);

        /**
         * ฟังก์ชันย่อย: วาดคำถามหนึ่งข้อ
         * ---------------------------------------------------------------------------------
         * คืออะไร: สร้าง HTML สำหรับคำถามแต่ละประเภท
         * ทำไมเป็นฟังก์ชันย่อย: เพื่อรองรับ paneldynamic ที่ต้องเรียกซ้ำ (recursive)
         * 
         * @param {Object} el - ข้อมูลคำถาม
         * @param {string} prefix - เลขข้อ (เช่น "1", "2.1")
         */
        function renderEl(el, prefix) {
            const div = document.createElement('div');
            div.className = 'space-y-3 mb-4';

            // กรณี heading (หัวข้อกลุ่มคำถาม) - ไม่มีช่องตอบ
            if (el.type === 'heading' || el.isHeading) {
                div.innerHTML =
                    `<h3 class="text-xl font-semibold text-gray-800 mb-2 whitespace-nowrap overflow-hidden truncate">${el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</h3>`;
                return div;
            }

            // เลขข้อ (ไม่แสดงถ้าเป็น displayOnly)
            const badgeHtml = el.displayOnly ? '' :
                `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${prefix}</span>`;
            
            // ส่วนหัวคำถาม (ชื่อ + required marker)
            div.innerHTML = `
              <div class="flex items-start gap-3">
                ${badgeHtml}
                <div class="flex-1">
                  <label class="block text-base font-semibold text-gray-800">${el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</label>
                  ${el.placeholder ? `<p class="text-sm text-gray-500 mb-2">${el.placeholder}</p>` : ''}
                </div>
              </div>
            `;

            // ----------------------------------------------------------------------------------
            // สร้าง input ตามประเภทคำถาม
            // ทำไมต้องแยกกัน: แต่ละประเภทมี HTML ที่แตกต่างกัน
            // ----------------------------------------------------------------------------------

            // คำถามแบบพิมพ์ข้อความสั้น
            if (el.type === 'text') {
                div.innerHTML +=
                    `<input type="text" class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500" placeholder="คำตอบของคุณ...">`;
            } 
            // คำถามแบบพิมพ์ข้อความยาว
            else if (el.type === 'textarea') {
                div.innerHTML +=
                    `<textarea class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="คำตอบของคุณ..."></textarea>`;
            } 
            // คำถามแบบ dropdown (เลือกได้ 1 อัน)
            else if (el.type === 'select') {
                const opts = (el.options || el.choices || []).map(o => `<option value="${o}">${o}</option>`).join('');
                div.innerHTML +=
                    `<select name="${el.id||el.name}" class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500"><option value="">กรุณาเลือก...</option>${opts}</select>`;
            } 
            // คำถามแบบ dropdown (เลือกได้หลายอัน)
            else if (el.type === 'multiselect') {
                const mopts = (el.options || el.choices || []).map(o => `<option>${o}</option>`).join('');
                div.innerHTML +=
                    `<select multiple class="w-full border-gray-300 rounded-md shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">${mopts}</select>`;
            } 
            // คำถามแบบ radio (เลือกได้ 1 อัน จากวงกลม)
            // สำคัญ: ใส่ value="${opt}" เพื่อให้ Skip Logic อ่านค่าได้
            else if (el.type === 'radio') {
                div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="${el.id||el.name}" value="${opt}" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                        <span class="text-gray-700">${opt}</span>
                    </label>
                `).join('') + `</div>`;
            } 
            // คำถามแบบ checkbox (เลือกได้หลายอัน จากสี่เหลี่ยม)
            // สำคัญ: ใส่ value="${opt}" เพื่อให้ Skip Logic อ่านค่าได้
            else if (el.type === 'checkbox') {
                div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="${el.id||el.name}" value="${opt}" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-gray-700">${opt}</span>
                    </label>
                `).join('') + `</div>`;
            } 
            // คำถามแบบให้คะแนน (rating)
            else if (el.type === 'rating') {
                let stars = '';
                const start = el.start || 1;
                const max = el.max || (start + 4);
                for (let i = start; i <= max; i++) {
                    stars += `<label class="cursor-pointer inline-flex items-center justify-center px-1">
                        <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                        <div class="w-12 h-12 rounded-full border-2 border-gray-200 flex items-center justify-center text-lg font-medium text-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-600 hover:border-blue-400 transition">
                            ${i}
                        </div>
                    </label>`;
                }
                div.innerHTML += `<div class="flex items-center justify-center gap-3">${stars}</div>`;
            } 
            // คำถามแบบวิดีโอ YouTube
            else if (el.type === 'video') {
                const emb = toYouTubeEmbed(el.videoUrl || '');  // แปลง URL เป็น embed URL
                if (emb) div.innerHTML +=
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                else div.innerHTML +=
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            } 
            // คำถามแบบ slider (เลื่อนค่า)
            else if (el.type === 'slider') {
                div.innerHTML += `<div class="px-2 py-4">
                    <input type="range" min="${el.min||0}" max="${el.max||100}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    <div class="flex justify-between text-sm text-gray-500 mt-2"><span>${el.min||0}</span><span>${el.max||100}</span></div>
                </div>`;
            } 
            // คำถามแบบ ใช่/ไม่ใช่ (boolean)
            else if (el.type === 'boolean') {
                div.innerHTML += `<div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${el.id||el.name}" value="true" class="w-5 h-5 text-blue-600"> <span>${el.trueLabel || 'ใช่'}</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${el.id||el.name}" value="false" class="w-5 h-5 text-blue-600"> <span>${el.falseLabel || 'ไม่ใช่'}</span></label>
                </div>`;
            } 
            // คำถามแบบอัพโหลดไฟล์
            else if (el.type === 'file') {
                div.innerHTML +=
                    `<input type="file" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>`;
            } 
            // คำถามแบบรูปภาพ
            else if (el.type === 'image') {
                if (el.displayOnly) {
                    // แสดงรูปอย่างเดียว (ไม่มีให้เลือก)
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                            <div class="block">
                              <div class="aspect-video rounded border overflow-hidden">
                                <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                              </div>
                            </div>
                          `).join('');
                        div.innerHTML += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                        if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        div.innerHTML +=
                            `<div class="grid grid-cols-2 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                } else {
                    // เลือกรูปได้
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                            <label class="cursor-pointer block">
                              <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                              <div class="aspect-video rounded border overflow-hidden">
                                <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                              </div>
                            </label>
                          `).join('');
                        div.innerHTML += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                        if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        div.innerHTML +=
                            `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                }
            } 
            // คำถามแบบจัดลำดับ (ranking) - ลากได้
            else if (el.type === 'ranking') {
                div.innerHTML += `<div id="ranking-${el.id}" class="space-y-2 border border-gray-200 rounded p-4 bg-gray-50">` + (el
                    .options || []).map((opt, i) => `
                    <div class="ranking-item flex items-center gap-3 p-3 bg-white border border-gray-200 rounded shadow-sm" draggable="true">
                        <span class="text-gray-400 font-bold w-6 text-center">${i+1}</span>
                        <span class="text-gray-700">${opt}</span>
                    </div>
                `).join('') + `</div>`;
            } 
            // คำถามแบบ panel dynamic (กลุ่มคำถามที่ทำซ้ำได้)
            // ทำไมต้อง recursive: เพราะ panel มีคำถามย่อยข้างใน
            else if (el.type === 'paneldynamic') {
                const count = parseInt(el.panelCount || 1, 10) || 1;  // จำนวน panel ที่จะแสดง
                const panelContainer = document.createElement('div');
                panelContainer.className = 'space-y-3';
                for (let p = 0; p < count; p++) {
                    const instWrap = document.createElement('div');
                    instWrap.className = 'p-4 bg-white border rounded-lg shadow-sm';
                    const title = document.createElement('div');
                    title.className = 'font-semibold text-gray-700 mb-3';
                    title.textContent = `${el.label || el.name || 'Panel'} ${p+1}`;
                    instWrap.appendChild(title);
                    // วาดคำถามย่อยในแต่ละ panel (recursive)
                    (el.templateElements || []).forEach((child, cidx) => {
                        const childIndex = (el.templateElements || []).slice(0, cidx + 1 || []).filter(x => !x
                            .isHeading && !x.displayOnly).length;
                        const childPrefix = `${prefix}.${childIndex}`;
                        const childNode = renderEl(child, childPrefix);  // เรียกตัวเอง (recursive)
                        instWrap.appendChild(childNode);
                    });
                    panelContainer.appendChild(instWrap);
                }
                div.appendChild(panelContainer);
            }

            return div;
        }

        // วนสร้างคำถามทุกข้อในหน้านี้
        // ทำไมต้องนับเลขข้อ: เพื่อแสดง "ข้อ 1", "ข้อ 2" (ไม่นับ heading และ displayOnly)
        page.elements.forEach((el, idx) => {
            const displayIndex = (page.elements.slice(0, idx + 1) || []).filter(x => !x.isHeading && !x
                .displayOnly).length;
            const node = renderEl(el, displayIndex);
            form.appendChild(node);
        });

        /**
         * ===========================================================================================
         * ส่วนที่ 3: อัพเดทปุ่มนำทาง
         * ===========================================================================================
         * คืออะไร: แสดง/ซ่อนปุ่มตามตำแหน่งหน้าปัจจุบัน
         * 
         * ทำงานอย่างไร:
         *    - หน้าแรก: ซ่อนปุ่ม "ก่อนหน้า"
         *    - หน้าสุดท้าย: ซ่อนปุ่ม "ถัดไป" แสดงปุ่ม "ส่ง"
         *    - หน้าอื่นๆ: แสดงทั้ง "ก่อนหน้า" และ "ถัดไป"
         */
        const pagesCount = getPreviewPages().length;
        if (previewIndex > 0) previewPrevBtn.classList.remove('hidden');
        else previewPrevBtn.classList.add('hidden');
        if (previewIndex < pagesCount - 1) {
            previewNextBtn.classList.remove('hidden');
            previewSubmitBtn.classList.add('hidden');
        } else {
            previewNextBtn.classList.add('hidden');
            previewSubmitBtn.classList.remove('hidden');
        }
        
        lucide.createIcons();  // อัพเดทไอคอน Lucide
        
        // ผูก event handlers สำหรับคำถามแบบ ranking (ลากได้)
        if (typeof attachPreviewEventListeners === 'function') attachPreviewEventListeners();
    }


    /**
     * ===========================================================================================
     * ส่วนที่ 4: Drag & Drop สำหรับคำถาม Ranking
     * ===========================================================================================
     * คืออะไร: ทำให้ผู้ใช้ลากจัดลำดับรายการใน Preview ได้
     * ทำไมต้องมี: คำถามแบบ ranking ต้องให้ลากจัดลำดับได้ในตัวอย่างด้วย
     */

    let _previewDraggedItem = null;  // เก็บ item ที่กำลังลากอยู่

    /**
     * ผูก Event Listeners สำหรับ ranking items
     * -----------------------------------------------------------------------------------------
     * คืออะไร: ทำให้ทุก ranking item ลากได้
     * ใช้เมื่อไหร่: หลังวาดหน้า Preview ใหม่
     */
    function attachPreviewEventListeners() {
        document.querySelectorAll('[id^="previewForm"], #previewForm').forEach(() => {});
        // หา ranking containers ใน preview form
        document.querySelectorAll('#previewForm [id^="ranking-"]').forEach(container => {
            container.querySelectorAll('.ranking-item').forEach(item => {
                item.setAttribute('draggable', 'true');
                item.addEventListener('dragstart', previewHandleDragStart);
                item.addEventListener('dragover', previewHandleDragOver);
                item.addEventListener('drop', previewHandleDrop);
                item.addEventListener('dragend', previewHandleDragEnd);
            });
        });
    }

    // เมื่อเริ่มลาก
    function previewHandleDragStart(e) {
        _previewDraggedItem = this;
        this.classList.add('dragging');  // เพิ่ม style ขณะลาก
        try { e.dataTransfer.effectAllowed = 'move'; } catch (err) {}
    }

    // เมื่อลากผ่าน (ต้อง preventDefault เพื่อให้ drop ได้)
    function previewHandleDragOver(e) {
        e.preventDefault();
    }

    // เมื่อวาง (drop)
    function previewHandleDrop(e) {
        e.preventDefault();
        if (!_previewDraggedItem || _previewDraggedItem === this) return;
        const parent = this.parentNode;
        const draggedIndex = Array.from(parent.children).indexOf(_previewDraggedItem);
        const targetIndex = Array.from(parent.children).indexOf(this);

        // สลับตำแหน่ง item
        if (draggedIndex < targetIndex) parent.insertBefore(_previewDraggedItem, this.nextSibling);
        else parent.insertBefore(_previewDraggedItem, this);
    }

    // เมื่อเลิกลาก
    function previewHandleDragEnd(e) {
        if (this) this.classList.remove('dragging');
        _previewDraggedItem = null;
    }


    /**
     * ===========================================================================================
     * ส่วนที่ 5: Event Listeners สำหรับปุ่มหลัก
     * ===========================================================================================
     * คืออะไร: ผูกปุ่มต่างๆ กับฟังก์ชัน
     */

    // ปุ่ม "ดูตัวอย่าง" (เปิด Preview Modal)
    document.getElementById('previewBtn').addEventListener('click', () => {
        previewIndex = 0;       // เริ่มจากหน้าแรก
        pageHistory = [];       // ล้าง history
        previewModal.classList.remove('hidden');
        previewModal.classList.add('flex');
        renderPreviewPage();
    });

    // ปุ่ม "ก่อนหน้า" (กลับหน้าที่มา)
    // ทำไมใช้ history: Skip Logic อาจข้ามหน้า เช่น 1 → 5
    //                  ถ้ากด "ก่อนหน้า" ต้องกลับไปหน้า 1 ไม่ใช่หน้า 4
    if (previewPrevBtn) previewPrevBtn.addEventListener('click', () => {
        if (pageHistory.length > 0) {
            previewIndex = pageHistory.pop();  // ดึงหน้าสุดท้ายจาก history
            console.log('Going back to page from history:', previewIndex);
            renderPreviewPage();
        }
    });

    // ปุ่ม "ถัดไป" (ไปหน้าถัดไป พร้อม Skip Logic)
    // ทำงานอย่างไร:
    //    1. เช็ค Skip Logic ว่าต้องข้ามไปหน้าไหน
    //    2. ถ้ามีเงื่อนไขตรง → ข้ามไปหน้าที่กำหนด
    //    3. ถ้าไม่มี → ไปหน้าถัดไปตามปกติ
    if (previewNextBtn) previewNextBtn.addEventListener('click', () => {
        const pages = getPreviewPages();
        const currentPageBeforeMove = previewIndex;  // บันทึกหน้าปัจจุบันก่อนย้าย
        
        // ตรวจสอบ Skip Logic (ถ้ามีฟังก์ชันจาก skip-logic.blade.php)
        if (typeof evaluatePageSkipLogic === 'function') {
            const skipResult = evaluatePageSkipLogic();
            console.log('Skip logic result:', skipResult);
            
            // กรณี: ข้ามไปส่งแบบสอบถามเลย
            if (skipResult === '__submit__') {
                alert('Skip Logic: ข้ามไปส่งแบบฟอร์ม');
                previewModal.classList.add('hidden');
                previewModal.classList.remove('flex');
                return;
            }
            
            // กรณี: ข้ามไปหน้าอื่น
            if (typeof skipResult === 'number' && skipResult >= 0) {
                console.log('Jumping to page index:', skipResult);
                pageHistory.push(currentPageBeforeMove);  // บันทึก history
                previewIndex = skipResult;
                renderPreviewPage();
                return;
            }
        }
        
        // กรณีปกติ: ไปหน้าถัดไป (+1)
        if (previewIndex < pages.length - 1) {
            pageHistory.push(currentPageBeforeMove);  // บันทึก history
            previewIndex += 1;
            renderPreviewPage();
        }
    });

    // ปุ่ม "ส่ง" (แสดงข้อความตัวอย่าง)
    if (previewSubmitBtn) previewSubmitBtn.addEventListener('click', () => {
        alert('ตัวอย่าง: เมื่อส่งจริง จะส่งข้อมูลผู้ตอบ');
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    });

    // ปุ่ม "ปิด" (ปิด Preview Modal)
    document.getElementById('closePreview').addEventListener('click', () => {
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    });
</script>
