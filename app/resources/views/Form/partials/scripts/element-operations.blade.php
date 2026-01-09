{{--
/**
 * ===========================================================================================
 * ไฟล์: element-operations.blade.php
 * ===========================================================================================
 * คืออะไร: จัดการการเพิ่ม ลบ และแสดงผลคำถาม (element) บน canvas กลาง
 * 
 * ทำไมต้องมี: เป็นหัวใจของเครื่องมือสร้างแบบสอบถาม
 *              - สร้างคำถามใหม่ตามประเภทที่เลือก
 *              - แสดง preview ของคำถามบน canvas
 *              - รองรับการลากย้ายตำแหน่ง (drag & drop)
 * 
 * มาจากไหน: ถูกเรียกใช้ใน Create-survey.blade.php และ Form.blade.php
 *            ทำงานร่วมกับ survey-state.blade.php (ที่เก็บข้อมูล state)
 * 
 * โครงสร้างหลัก:
 *    1. addElement(type) - เพิ่มคำถามใหม่ต่อท้าย
 *    2. addElementAtIndex(type, index) - เพิ่มคำถามที่ตำแหน่งเฉพาะ
 *    3. render() - วาดคำถามทั้งหมดบน canvas
 * 
 * ประเภทคำถามที่รองรับ:
 *    - text: ช่องกรอกข้อความสั้น
 *    - heading: หัวข้อ/ส่วนหัว
 *    - textarea: ช่องกรอกข้อความยาว
 *    - radio: ตัวเลือกเดียว (วงกลม)
 *    - checkbox: ตัวเลือกหลายข้อ (เครื่องหมายถูก)
 *    - select: dropdown เลือกอันเดียว
 *    - multiselect: dropdown เลือกหลายอัน
 *    - rating: ให้คะแนน (1-5, 1-10)
 *    - slider: ตัวเลื่อนเลือกค่า
 *    - boolean: ใช่/ไม่ใช่
 *    - file: อัพโหลดไฟล์
 *    - image: รูปภาพ (แสดง หรือเลือก)
 *    - video: วิดีโอ YouTube
 *    - ranking: จัดลำดับ (ลาก)
 *    - paneldynamic: ชุดคำถามย่อย (เพิ่มแถวได้)
 */
--}}
<script>
    /**
     * ===========================================================================================
     * ส่วนที่ 1: เพิ่มคำถามใหม่ - addElement(type)
     * ===========================================================================================
     * คืออะไร: สร้างคำถามใหม่ตามประเภทที่เลือก และเพิ่มต่อท้ายรายการ
     * 
     * ทำไมต้องแยก default ตาม type:
     *    - แต่ละประเภทมีคุณสมบัติต่างกัน เช่น radio ต้องมี options
     *    - slider ต้องมี min, max, step
     *    - rating ต้องมี start, max
     *    ดังนั้นต้องตั้งค่าเริ่มต้นที่เหมาะสมตามประเภท
     * 
     * @param type - ประเภทคำถาม เช่น 'text', 'radio', 'checkbox'
     */
    function addElement(type) {
        // สร้าง object คำถามใหม่พร้อมค่าเริ่มต้นพื้นฐาน
        const el = {
            id: uid(),              // สร้าง id แบบสุ่ม
            type,                   // ประเภทคำถาม
            label: '',              // ข้อความคำถาม (เริ่มว่าง)
            required: false,        // จำเป็นต้องตอบหรือไม่
            placeholder: '',        // placeholder สำหรับช่องกรอก
            options: []             // ตัวเลือก (สำหรับ radio, checkbox, select)
        };

        // ตั้งค่าเริ่มต้นเพิ่มเติมตามประเภท
        if (type === 'text') el.label = '';
        if (type === 'heading') {
            el.label = '';
            el.isHeading = true;    // เครื่องหมายว่าเป็นหัวข้อ (ไม่นับเป็นคำถาม)
        }
        if (type === 'textarea') el.label = '';
        if (type === 'rating') {
            el.label = '';
            el.start = 1;           // เริ่มที่เลข 1
            el.max = 5;             // สูงสุด 5 (ค่าเริ่มต้น)
        }
        if (type === 'slider') {
            el.label = '';
            el.min = 0;             // ค่าต่ำสุด
            el.max = 100;           // ค่าสูงสุด
            el.step = 1;            // เพิ่มทีละ
        }
        if (type === 'boolean') {
            el.label = '';
            el.trueLabel = 'ใช่';   // ข้อความตัวเลือก "ใช่"
            el.falseLabel = 'ไม่ใช่'; // ข้อความตัวเลือก "ไม่ใช่"
        }
        if (type === 'file') el.label = '';
        if (type === 'image') el.label = '';
        if (type === 'video') {
            el.label = '';
            el.displayOnly = true;  // แสดงอย่างเดียว (ไม่ต้องตอบ)
            el.videoUrl = '';       // URL ของวิดีโอ
        }
        // image_display = รูปภาพแสดงอย่างเดียว (ไม่ใช่ให้เลือก)
        if (type === 'image_display') {
            el.type = 'image';      // ใช้ type เดียวกับ image
            el.label = '';
            el.displayOnly = true;  // แสดงอย่างเดียว
            el.options = [];        // รูปภาพจะเก็บใน options
        }
        if (type === 'ranking') el.label = '';
        if (type === 'paneldynamic') {
            el.label = 'ชุดคำถามย่อย (Panel)';
            el.templateElements = [];  // คำถามย่อยภายใน panel
            el.panelCount = 1;         // จำนวนชุดเริ่มต้น
            el.addRowText = 'เพิ่มชุดคำถาม';
            el.isPanel = true;
        }
        // ประเภทที่ต้องมีตัวเลือก: ใส่ค่าเริ่มต้น 3 ตัวเลือก
        if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(type)) {
            el.options = ['ตัวเลือกที่ 1', 'ตัวเลือกที่ 2', 'ตัวเลือกที่ 3'];
        }

        // เพิ่มคำถามลงใน state และวาดใหม่
        state.elements.push(el);
        render();
        // เลือกคำถามที่เพิ่งสร้างเพื่อให้แก้ไขได้เลย
        selectElement(el.id);
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 2: เพิ่มคำถามที่ตำแหน่งเฉพาะ - addElementAtIndex(type, index)
     * ===========================================================================================
     * คืออะไร: เหมือน addElement แต่แทรกที่ตำแหน่งที่กำหนดแทนการต่อท้าย
     * 
     * ทำไมต้องมี: เมื่อผู้ใช้ลากคำถามจาก toolbox มาวางระหว่างคำถามที่มีอยู่
     *              ต้องแทรกตรงตำแหน่งที่วาง ไม่ใช่ต่อท้าย
     * 
     * @param type - ประเภทคำถาม
     * @param index - ตำแหน่งที่จะแทรก (0 = แรกสุด)
     */
    function addElementAtIndex(type, index) {
        // สร้าง object คำถามใหม่ (เหมือน addElement)
        const el = {
            id: uid(),
            type,
            label: '',
            required: false,
            placeholder: '',
            options: []
        };

        // ตั้งค่าเริ่มต้นตามประเภท (เหมือน addElement)
        if (type === 'text') el.label = '';
        if (type === 'heading') {
            el.label = '';
            el.isHeading = true;
        }
        if (type === 'textarea') el.label = '';
        if (type === 'rating') {
            el.label = '';
            el.start = 1;
            el.max = 5;
        }
        if (type === 'slider') {
            el.label = '';
            el.min = 0;
            el.max = 100;
            el.step = 1;
    
        
        }
        if (type === 'boolean') {
            el.label = '';
            el.trueLabel = 'ใช่';
            el.falseLabel = 'ไม่ใช่';
        }
        if (type === 'file') el.label = '';
        if (type === 'image') el.label = '';
        if (type === 'video') {
            el.label = '';
            el.displayOnly = true;
            el.videoUrl = '';
        }
        if (type === 'image_display') {
            el.type = 'image';
            el.label = '';
            el.displayOnly = true;
            el.options = [];
        }
        if (type === 'ranking') el.label = '';
        if (type === 'paneldynamic') {
            el.label = 'ชุดคำถามย่อย (Panel)';
            el.templateElements = [];
            el.panelCount = 1;
            el.addRowText = 'เพิ่มชุดคำถาม';
            el.isPanel = true;
        }
        if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(type)) {
            el.options = ['ตัวเลือกที่ 1', 'ตัวเลือกที่ 2', 'ตัวเลือกที่ 3'];
        }

        // แทรกคำถามที่ตำแหน่งที่กำหนด (ถ้า index ไม่ถูกต้องจะเพิ่มต่อท้าย)
        if (typeof index === 'number' && index >= 0 && index <= state.elements.length) {
            state.elements.splice(index, 0, el);  // แทรกที่ตำแหน่ง index
        } else {
            state.elements.push(el);  // เพิ่มต่อท้าย
        }
        render();
        selectElement(el.id);
    }

    /**
     * ===========================================================================================
     * ส่วนที่ 3: แสดงผลคำถามบน Canvas - render()
     * ===========================================================================================
     * คืออะไร: วาดคำถามทั้งหมดใน state.elements ลงบน canvas (dropZone)
     * 
     * ทำไมต้องมี: เมื่อข้อมูลใน state เปลี่ยน (เพิ่ม/ลบ/แก้ไขคำถาม)
     *              ต้องวาด UI ใหม่ให้ตรงกับข้อมูลปัจจุบัน
     * 
     * ทำงานอย่างไร:
     *    1. ล้าง canvas เดิม
     *    2. ถ้าไม่มีคำถาม แสดง emptyState
     *    3. วนลูปสร้าง HTML ของแต่ละคำถามตามประเภท
     *    4. ผูก event listeners (click, drag, drop)
     *    5. เรียก lucide.createIcons() เพื่อแสดงไอคอน
     */
    function render() {
        dropZone.innerHTML = '';  // ล้าง canvas เดิม
        
        // ถ้าไม่มีคำถาม แสดงข้อความว่าง (emptyState)
        if (state.elements.length === 0) {
            dropZone.appendChild(emptyState);
            return;
        }

        // วนลูปสร้าง HTML ของแต่ละคำถาม
        state.elements.forEach((el, index) => {
            // คำนวณหมายเลขลำดับ (ไม่นับ heading และ displayOnly)
            const displayIndex = state.elements.slice(0, index + 1).filter(x => !x.isHeading && !x.displayOnly).length;
            // สร้าง badge แสดงหมายเลข (ยกเว้น displayOnly)
            const headerBadge = el.displayOnly ? '' :
                `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayIndex}</span>`;
            
            // สร้าง div สำหรับคำถาม
            const div = document.createElement('div');
            div.dataset.id = el.id;
            div.className =
                `canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === el.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}`;
            // เมื่อคลิกที่ card ให้เลือกคำถามนี้
            div.onclick = (e) => {
                e.stopPropagation();
                selectElement(el.id);
            };

            // === Drag & Drop สำหรับเรียงลำดับคำถาม ===
            // เมื่อลากคำถามอื่นมาเหนือ card นี้
            div.addEventListener('dragover', (ev) => {
                ev.preventDefault();
                div.classList.add('drop-over');  // แสดง highlight
            });
            div.addEventListener('dragleave', () => {
                div.classList.remove('drop-over');  // ซ่อน highlight
            });
            // เมื่อวาง (drop) คำถามลงบน card นี้
            div.addEventListener('drop', (ev) => {
                ev.preventDefault();
                div.classList.remove('drop-over');
                const movedId = ev.dataTransfer.getData('move-card');  // id ของคำถามที่ลากมา
                if (!movedId) return;
                // หาตำแหน่งต้นทางและปลายทาง
                const from = state.elements.findIndex(x => x.id === movedId);
                const to = state.elements.findIndex(x => x.id === el.id);
                if (from === -1 || to === -1 || from === to) return;
                // ย้ายคำถามไปตำแหน่งใหม่
                const item = state.elements.splice(from, 1)[0];
                let insertAt = to;
                if (from < to) insertAt = to - 1;
                if (insertAt < 0) insertAt = 0;
                state.elements.splice(insertAt, 0, item);
                render();
                selectElement(movedId);  // เลือกคำถามที่ย้าย
            });

            let content = '';

            // === สร้าง HTML ตามประเภทคำถาม ===
            
            // กรณี heading: หัวข้อที่แก้ไขได้โดยตรง (contenteditable)
            if (el.type === 'heading') {
                content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                <h2 class="text-2xl font-bold text-gray-900 whitespace-nowrap overflow-hidden truncate heading-edit" contenteditable="true" data-id="${el.id}">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</h2>
              </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;
                content += `<div class="pl-0 pointer-events-auto opacity-100"></div>`;
            } 
            // กรณี paneldynamic: ชุดคำถามย่อยที่เพิ่มแถวได้
            else if (el.type === 'paneldynamic') {
                content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-center gap-3">
                ${headerBadge}
                <h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
              </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                // สร้าง HTML แสดงตัวอย่างชุดคำถามย่อย
                // แสดงหลายชุด (instances) ตามค่า panelCount
                content += `<div class="pl-6 pointer-events-auto space-y-3">`;
                const instances = el.panelCount || 1;  // จำนวนชุดที่จะแสดง
                for (let pi = 0; pi < instances; pi++) {
                    content += `<div class="mt-2 p-3 bg-gray-50 rounded border border-gray-100">`;
                    content +=
                        `<div class="flex items-center justify-between text-sm text-gray-600 mb-2"><div>ชุดที่ ${pi + 1}</div></div>`;
                    content += `<div class="space-y-2">`;
                    // แสดงคำถามย่อยภายใน panel
                    content += (el.templateElements || []).map((c, ci) => {
                        const childIndex = (el.templateElements || []).slice(0, ci + 1).filter(x => !x
                            .isHeading).length;
                        const disp = `${displayIndex}.${childIndex}`;  // หมายเลขแบบ 1.1, 1.2
                        if (c.type === 'paneldynamic') return renderPanelHTML(c, disp, el.id);
                        return renderChildPreview(c, disp, el.id);
                    }).join('');
                    content += `</div>`;
                    content += `</div>`;
                }
                // พื้นที่วางเพื่อเพิ่มคำถามย่อยใหม่ (drop zone ของ panel)
                content +=
                    `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${el.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${el.id}'); return } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${el.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
                content += `</div>`;

                // ใส่ HTML ลง DOM
                div.innerHTML = content;
                dropZone.appendChild(div);
                lucide.createIcons();
                // ป้องกันไม่ให้ click ใน drop zone bubble ขึ้นไป
                div.querySelectorAll('[data-panel-drop]').forEach(n => n.addEventListener('click', (ev) => ev
                    .stopPropagation()));
                return;
            } 
            // กรณีคำถามทั่วไป (ไม่ใช่ heading หรือ paneldynamic)
            else {
                // แสดง Skip Logic badge ถ้ามีเงื่อนไขข้ามหน้า
                const skipBadge = (el.skipRules && el.skipRules.length > 0) ? 
                    `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded-full" title="มีเงื่อนไขข้ามหน้า"><i data-lucide="git-branch" class="w-3 h-3"></i>Logic</span>` : '';
                
                content += `
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center gap-3">
                  ${headerBadge}
                  <h4 class="font-medium text-gray-800 text-lg whitespace-nowrap overflow-hidden truncate">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
                  ${skipBadge}
                </div>
              <div class="opacity-0 group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Duplicate"><i data-lucide="copy" class="w-4 h-4"></i></button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                content += `<div class="pl-9 pointer-events-none opacity-80">`;
            }

            // === สร้าง preview ตามประเภทคำถาม ===
            
            // text: ช่องกรอกข้อความสั้น
            if (el.type === 'text') {
                content +=
                    `<input type="text" class="w-full border-b border-gray-300 py-2 bg-transparent text-gray-600 placeholder-gray-300" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled>`;
            } 
            // textarea: ช่องกรอกข้อความยาว
            else if (el.type === 'textarea') {
                content +=
                    `<textarea class="w-full border border-gray-300 rounded-md p-3 bg-gray-50 text-gray-600 placeholder-gray-300" rows="3" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled></textarea>`;
            } 
            // select: dropdown เลือกอันเดียว
            else if (el.type === 'select') {
                const selOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                    .join('') : '<option>กรุณาเลือก...</option>';
                content +=
                    `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" disabled>${selOpts}</select><i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i></div>`;
            } 
            // multiselect: dropdown เลือกหลายอัน
            else if (el.type === 'multiselect') {
                const msOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                    .join('') : '<option>ตัวเลือก 1</option><option>ตัวเลือก 2</option>';
                content +=
                    `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" multiple disabled>${msOpts}</select></div>`;
            } 
            // radio: ตัวเลือกเดียว (วงกลม)
            else if (el.type === 'radio') {
                content += `<div class="space-y-3">`;
                (el.options || []).forEach(function(opt) {
                    content +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            } 
            // checkbox: ตัวเลือกหลายข้อ (เครื่องหมายถูก)
            else if (el.type === 'checkbox') {
                content += `<div class="space-y-3">`;
                (el.options || []).forEach(function(opt) {
                    content +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            } 
            // image: รูปภาพ (แสดงอย่างเดียว หรือให้เลือก)
            else if (el.type === 'image') {
                if (el.displayOnly) {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                    <div class="block">
                      <div class="aspect-video rounded border overflow-hidden">
                        <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                      </div>
                    </div>
                  `).join('');
                        content += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                        if (el.caption) content +=
                            `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        content +=
                            `<div class="grid grid-cols-2 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                } else {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                    <label class="cursor-pointer block">
                      <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                      <div class="aspect-video rounded border overflow-hidden">
                        <img src="${src}" alt="${el.alt||''}" class="w-full h-full object-cover" />
                      </div>
                    </label>
                  `).join('');
                        content += `<div class="grid grid-cols-3 gap-3">${imgs}</div>`;
                        if (el.caption) content +=
                            `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        content +=
                            `<div class="grid grid-cols-3 gap-4"><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div><div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                }
            } 
            // video: วิดีโอ YouTube
            else if (el.type === 'video') {
                // แปลง URL เป็น embed URL
                const emb = toYouTubeEmbed(el.videoUrl || '');
                if (emb) content +=
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                else content +=
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            } 
            // rating: ให้คะแนน (แสดงเป็นวงกลมตัวเลข)
            else if (el.type === 'rating') {
                let chips = '';
                const start = el.start || 1;
                const max = el.max || (start + 4);
                for (let i = start; i <= max; i++) {
                    chips +=
                        `<div class="px-1"><div class="w-12 h-12 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 font-medium">${i}</div></div>`;
                }
                content += `<div class="flex items-center justify-center gap-3">${chips}</div>`;
            } 
            // slider: ตัวเลื่อนเลือกค่า
            else if (el.type === 'slider') {
                content +=
                    `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 bg-blue-600 rounded-full -top-1 border-2 border-white shadow"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${el.min || 0}</span><span>${el.max || 100}</span></div></div>`;
            } 
            // boolean: ใช่/ไม่ใช่
            else if (el.type === 'boolean') {
                content +=
                    `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.trueLabel || 'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.falseLabel || 'ไม่ใช่'}</span></label></div>`;
            } 
            // file: อัพโหลดไฟล์
            else if (el.type === 'file') {
                content +=
                    `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
            } 
            // ranking: จัดลำดับ (แสดงรายการที่ลากได้)
            else if (el.type === 'ranking') {
                content += `<div class="space-y-2">`;
                (el.options || ['Item A', 'Item B', 'Item C']).forEach((opt, i) => {
                    content +=
                        `<div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded"><i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            }

            content += `</div>`;  // ปิด div ของ preview

            // ใส่ HTML ลงใน div และ append ลง canvas
            div.innerHTML = content;
            dropZone.appendChild(div);

            // === Event Listeners สำหรับ heading ที่แก้ไขได้ ===
            if (el.type === 'heading') {
                const headingNode = div.querySelector('.heading-edit');
                if (headingNode) {
                    // กด Enter ให้หยุดแก้ไข
                    headingNode.addEventListener('keydown', (ev) => {
                        if (ev.key === 'Enter') {
                            ev.preventDefault();
                            headingNode.blur();
                        }
                    });

                    // เมื่อพิมพ์ ให้อัพเดตค่า label ทันที
                    headingNode.addEventListener('input', (ev) => {
                        const id = headingNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = headingNode.textContent.trim();
                        if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
                    });

                    // เมื่อหยุดแก้ไข ให้ render ใหม่
                    headingNode.addEventListener('blur', () => {
                        const id = headingNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = headingNode.textContent.trim();
                        render();
                        selectElement(el.id);
                    });
                }
            }

            // === Drag Handle สำหรับลากย้ายคำถาม ===
            const cardHandle = div.querySelector('.drag-handle');
            if (cardHandle) {
                cardHandle.draggable = true;
                // เมื่อเริ่มลาก
                cardHandle.addEventListener('dragstart', (ev) => {
                    ev.dataTransfer.setData('move-card', el.id);  // เก็บ id ไว้ใน dataTransfer
                    ev.dataTransfer.effectAllowed = 'move';
                    div.classList.add('opacity-50');  // ทำให้โปร่งใส
                });
                // เมื่อหยุดลาก
                cardHandle.addEventListener('dragend', () => {
                    div.classList.remove('opacity-50');
                    document.querySelectorAll('.canvas-element.drop-over').forEach(n => n.classList
                        .remove('drop-over'));
                });
            }
        });
        
        // สร้างไอคอน Lucide
        lucide.createIcons();
        
        // อัพเดต preview และ JSON (ถ้ามีฟังก์ชันนี้)
        try {
            if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
        } catch (err) {}
    }
</script>
