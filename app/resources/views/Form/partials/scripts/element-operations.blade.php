{{--
/**
 * ===========================================================================================
 * ไฟล์: element-operations.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์หลักสำหรับเพิ่ม/ลบ/แสดงผล element บน canvas
 *
 * ทำไมต้องมี: เป็นแกนกลางของระบบสร้างแบบสอบถาม ควบคุม:
 *    - การสร้าง element ใหม่ตาม type
 *    - การแสดงผล (render) ทุก element บน canvas
 *    - การจัดการ interaction (hover, click, drag)
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ survey-state.blade.php (ข้อมูล state)
 *            และ render-helpers.blade.php (ฟังก์ชันช่วย render)
 *
 * ฟังก์ชันหลัก:
 *    - addElement(type): สร้าง element ใหม่และเพิ่มท้าย array
 *    - addElementAtIndex(type, index): สร้าง element และแทรกที่ตำแหน่งกำหนด
 *    - render(): วาด element ทั้งหมดบน canvas ใหม่
 *
 * การทำงาน:
 *    1. สร้าง object element พร้อมค่า default ตาม type
 *    2. เพิ่มลง state.elements
 *    3. เรียก render() เพื่อวาดใหม่
 *    4. เรียก selectElement() เพื่อโฟกัส
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ฟังก์ชันสร้าง Element (Create Functions)
     * ===========================================================================================
     * คืออะไร: จุดเริ่มต้นการเพิ่มคำถามใหม่ลงแบบสอบถาม
     * 
     * หลักการ:
     *    - ตั้งค่า default properties ตามชนิด
     *    - หลังเพิ่มแล้วเรียก render() และ selectElement()
     */

    /**
     * addElement - สร้าง element ใหม่และเพิ่มท้าย array
     * คืออะไร: สร้างคำถามใหม่ตาม type ที่กำหนด
     * ทำไม: เมื่อผู้ใช้ลากหรือคลิกเครื่องมือจาก toolbox
     * พารามิเตอร์: type - ชนิดของคำถาม เช่น 'text', 'radio', 'rating'
     */
    function addElement(type) {
        /*
         * สร้าง element object พร้อมค่าเริ่มต้น
         * ทำไม: ทุก element ต้องมี id, type, label, required, placeholder, options
         */
        const el = {
            id: uid(),           // สร้าง id เฉพาะ
            type,                // ชนิดของคำถาม
            label: '',           // ชื่อคำถาม
            required: false,     // บังคับตอบหรือไม่
            placeholder: '',     // ข้อความแนะนำ
            options: []          // ตัวเลือก (สำหรับ radio, checkbox, select)
        };

        if (type === 'text') el.label = '';               // ช่องพิมพ์บรรทัดเดียว
        if (type === 'heading') {                         // หัวข้อ/ข้อความ
            el.label = '';
            el.isHeading = true;  // ทำเครื่องหมายว่าเป็น heading
        }
        if (type === 'textblock') {
            el.label = '';
            el.displayOnly = true;
        }
        if (type === 'textarea') el.label = '';           // ช่องพิมพ์หลายบรรทัด
        if (type === 'rating') {                          // คะแนน (rating)
            el.label = '';
            el.start = 1;   // เริ่มที่ 1
            el.max = 5;     // สิ้นสุดที่ 5
        }
        if (type === 'slider') {                          // แถบเลื่อน (slider)
            el.label = '';
            el.min = 0;     // ค่าต่ำสุด
            el.max = 100;   // ค่าสูงสุด
            el.step = 1;    // ขั้นเพิ่ม/ลด
        }
        if (type === 'boolean') {                         // ใช่/ไม่ใช่ (boolean)
            el.label = '';
            el.trueLabel = 'ใช่ (YES)';
            el.falseLabel = 'ไม่ใช่ (NO)';
        }
        if (type === 'file') el.label = '';
        if (type === 'image') {
            el.label = '';
            el.imageFit = 'contain';
        }
        if (type === 'video') {
            el.label = '';
            el.displayOnly = true;  // เป็นแค่แสดง ไม่ต้องตอบ
            el.videoUrl = '';       // URL YouTube
        }
        // image_display: รูปภาพแสดงอย่างเดียว (ไม่ต้องเลือก)
        if (type === 'image_display') {
            el.type = 'image';
            el.label = '';
            el.displayOnly = true;
            el.options = [];
            el.imageFit = 'contain';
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

        /*
         * เพิ่ม element ลง state และแสดงผล
         */
        state.elements.push(el);  // เพิ่มท้าย array
        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
        render();                  // วาด canvas ใหม่
        selectElement(el.id);      // เลือก element ที่สร้าง
    }

    /**
     * addElementAtIndex - สร้าง element และแทรกที่ตำแหน่งกำหนด
     * คืออะไร: เหมือน addElement แต่แทรกตรงตำแหน่งแทนที่เพิ่มท้าย
     * ทำไม: เมื่อผู้ใช้ลากวางตรงตำแหน่งที่ต้องการ
     * พารามิเตอร์:
     *    - type: ชนิดของคำถาม
     *    - index: ตำแหน่งที่จะแทรก (0-based)
     */
    function addElementAtIndex(type, index) {
        const el = {
            id: uid(),
            type,
            label: '',
            required: false,
            placeholder: '',
            options: []
        };

        if (type === 'text') el.label = '';
        if (type === 'heading') {
            el.label = '';
            el.isHeading = true;
        }
        if (type === 'textblock') {
            el.label = '';
            el.displayOnly = true;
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
            el.trueLabel = 'ใช่ (YES)';
            el.falseLabel = 'ไม่ใช่ (NO)';
        }
        if (type === 'file') el.label = '';
        if (type === 'image') {
            el.label = '';
            el.imageFit = 'contain';
        }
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
            el.imageFit = 'contain';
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

        // แทรก element ลงตำแหน่งที่ระบุ (หรือ append ถ้า index ไม่ถูกต้อง)
        if (typeof index === 'number' && index >= 0 && index <= state.elements.length) {
            state.elements.splice(index, 0, el);
        } else {
            state.elements.push(el);
        }
        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
        render();
        selectElement(el.id);
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 2: ฟังก์ชัน render - วาด element ทั้งหมดบน canvas
     * ===========================================================================================
     * คืออะไร: สร้าง HTML สำหรับทุก element ใน state.elements
     * 
     * ทำไมต้องมี: เป็นฟังก์ชันหลักที่เรียกทุกครั้งที่มีการเปลี่ยนแปลง:
     *    - เพิ่ม/ลบ element
     *    - เปลี่ยน label, placeholder, options
     *    - เลื่อนลำดับ
     * 
     * การทำงาน:
     *    1. ล้าง dropZone
     *    2. ถ้าไม่มี element: แสดง emptyState
     *    3. วน state.elements และสร้าง HTML ตาม type
     *    4. ผูก event listeners
     *    5. เรียก lucide.createIcons() เพื่อสร้างไอคอน
     */
    function render() {
        dropZone.innerHTML = '';
        if (state.elements.length === 0) {
            dropZone.appendChild(emptyState);
            return;
        }

        state.elements.forEach((el, index) => {
            const displayIndex = state.elements.slice(0, index + 1).filter(x => !x.isHeading && !x.displayOnly).length;
            const headerBadge = el.displayOnly ? '' :
                `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${displayIndex}</span>`;
            const div = document.createElement('div');
            div.dataset.id = el.id;
            div.className =
                `canvas-element p-6 bg-white rounded-lg border cursor-pointer relative group hover:shadow-md ${selectedId === el.id ? 'selected border-blue-600 ring-1 ring-blue-200' : 'border-gray-200'}`;
            div.onclick = (e) => {
                e.stopPropagation();
                selectElement(el.id);
            };

            // รองรับการลาก element มาวางเหนือ card เพื่อ reorder
            div.addEventListener('dragover', (ev) => {
                ev.preventDefault();
                div.classList.add('drop-over');
                const rect = div.getBoundingClientRect();
                const midY = rect.top + rect.height / 2;
                const before = ev.clientY < midY;
                if (typeof window.placeInsertIndicatorAt === 'function') {
                    const targetIndex = before ? index : (index + 1);
                    window.placeInsertIndicatorAt(targetIndex);
                    dropZone.dataset.insertIndex = String(targetIndex);
                }
            });
            div.addEventListener('dragleave', () => {
                div.classList.remove('drop-over');
            });
            div.addEventListener('drop', (ev) => {
                ev.preventDefault();
                div.classList.remove('drop-over');
                if (typeof window.clearInsertIndicator === 'function') window.clearInsertIndicator();
                const movedId = ev.dataTransfer.getData('move-card');
                if (!movedId) return;
                const from = state.elements.findIndex(x => x.id === movedId);
                const to = state.elements.findIndex(x => x.id === el.id);
                if (from === -1 || to === -1 || from === to) return;
                const item = state.elements.splice(from, 1)[0];
                const rect = div.getBoundingClientRect();
                const midY = rect.top + rect.height / 2;
                const before = ev.clientY < midY;
                let insertAt = before ? to : (to + 1);
                if (from < insertAt) insertAt = insertAt - 1;
                if (insertAt < 0) insertAt = 0;
                state.elements.splice(insertAt, 0, item);
                if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                render();
                selectElement(movedId);
            });

            let content = '';

                        // กรณี heading ให้แสดง contenteditable เพื่อแก้หัวข้อได้โดยตรง
                        if (el.type === 'heading') {
                content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-start gap-3 min-w-0 flex-1">
                <h2 class="text-2xl font-bold text-gray-900 flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere] heading-edit" contenteditable="true" data-id="${el.id}">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'}</h2>
              </div>
              <div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;
                content += `<div class="pl-0 pointer-events-auto opacity-100">` +
                    (el.placeholder ? `<p class="text-sm text-gray-500 mt-2 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(el.placeholder)}</p>` : '') +
                    `</div>`;
            } else if (el.type === 'textblock') {
                content += `
            <div class="flex justify-between items-start mb-2">
              <div class="flex items-start gap-3 min-w-0 flex-1">
                <div class="text-gray-700 text-base leading-relaxed flex-1 min-w-0 break-words whitespace-pre-wrap [overflow-wrap:anywhere] textblock-edit" contenteditable="true" data-id="${el.id}">${el.label ? formatMultiline(el.label) : '<span class="text-gray-400 italic">ข้อความ</span>'}</div>
              </div>
              <div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;
            } else if (el.type === 'paneldynamic') {
                content += `
            <div class="flex justify-between items-start mb-4">
              <div class="flex items-start gap-3 min-w-0 flex-1">
                ${headerBadge}
                <h4 class="font-medium text-gray-800 text-lg flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere]">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
              </div>
              <div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                content += (el.placeholder ? `<p class="pl-9 text-sm text-gray-500 mb-3 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(el.placeholder)}</p>` : '');

                // กรณี paneldynamic: แสดงตัวอย่างหลายชุด (instances) ตาม panelCount
                // และแสดงพื้นที่รับ drop เฉพาะสำหรับเพิ่ม child element
                content += `<div class="pl-6 pointer-events-auto space-y-3">`;
                const instances = el.panelCount || 1;
                for (let pi = 0; pi < instances; pi++) {
                    content += `<div class="mt-2 p-3 bg-gray-50 rounded border border-gray-100">`;
                    content +=
                        `<div class="flex items-center justify-between text-sm text-gray-600 mb-2"><div>ชุดที่ ${pi + 1}</div></div>`;
                    content += `<div class="space-y-2">`;
                    content += (el.templateElements || []).map((c, ci) => {
                        const childIndex = (el.templateElements || []).slice(0, ci + 1).filter(x => !x
                            .isHeading && !x.displayOnly).length;
                        const disp = `${displayIndex}.${childIndex}`;
                        if (c.type === 'paneldynamic') return renderPanelHTML(c, disp, el.id);
                        return renderChildPreview(c, disp, el.id);
                    }).join('');
                    content += `</div>`;
                    content += `</div>`;
                }
                // drop zone ของ panel: รองรับทั้งการย้าย card และการเพิ่ม child ใหม่จาก toolbox
                content +=
                    `<div class="mt-3 p-3 border-dashed border-2 border-gray-100 rounded text-center text-sm text-gray-500" data-panel-drop="${el.id}" ondragover="event.preventDefault(); this.classList.add('ring-2','ring-blue-300');" ondragleave="this.classList.remove('ring-2','ring-blue-300');" ondrop="(function(ev){ ev.preventDefault(); ev.stopPropagation(); this.classList.remove('ring-2','ring-blue-300'); const moved = ev.dataTransfer.getData('move-card'); if (moved) { moveCardToPanel(moved, '${el.id}'); return; } const type = ev.dataTransfer.getData('type'); if (type) addChildElement('${el.id}', type); }).call(this,event)">ลากเครื่องมือจากกล่องเครื่องมือมาวางที่นี่ เพื่อเพิ่มเป็นคำถามย่อยในชุด</div>`;
                content += `</div>`;

                // ใส่ HTML ของ panel ลงใน DOM
                div.innerHTML = content;
                dropZone.appendChild(div);
                if (typeof window.recreateLucide === 'function') window.recreateLucide();
                div.querySelectorAll('[data-panel-drop]').forEach(n => n.addEventListener('click', (ev) => ev
                    .stopPropagation()));
                // ผูก drag/drop ภายใน panel: อินดิเคเตอร์และคำนวณตำแหน่งแทรก
                div.querySelectorAll('[data-panel-container]').forEach(container => {
                    const panelId = container.getAttribute('data-panel-container');
                    container.addEventListener('dragover', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        const idx = window.getDropIndexInContainer(ev, container);
                        if (typeof window.placeInsertIndicatorAtIn === 'function') window.placeInsertIndicatorAtIn(container, idx);
                        container.dataset.insertIndex = String(idx);
                    });
                    container.addEventListener('dragleave', (ev) => {
                        if (!container.contains(ev.relatedTarget)) {
                            delete container.dataset.insertIndex;
                            if (typeof window.clearInsertIndicator === 'function') window.clearInsertIndicator();
                        }
                    });
                    container.addEventListener('drop', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        const type = ev.dataTransfer.getData('type');
                        const idxStr = container.dataset.insertIndex;
                        const idx = typeof idxStr !== 'undefined' ? parseInt(idxStr,10) : undefined;
                        delete container.dataset.insertIndex;
                        if (typeof window.clearInsertIndicator === 'function') window.clearInsertIndicator();
                        if (type) {
                            if (typeof addChildElementAtIndex === 'function' && typeof idx === 'number') {
                                addChildElementAtIndex(panelId, type, idx);
                            } else {
                                addChildElement(panelId, type);
                            }
                            return;
                        }
                        const movedChild = ev.dataTransfer.getData('move-child');
                        const movedParent = ev.dataTransfer.getData('move-child-parent');
                        if (movedChild && movedParent === panelId) {
                            const panel = findElementRecursive(panelId);
                            if (!panel || !panel.templateElements) return;
                            const from = panel.templateElements.findIndex(c => c.id === movedChild);
                            if (from === -1) return;
                            const targetIndex = (typeof idx === 'number') ? idx : panel.templateElements.length;
                            const item = panel.templateElements.splice(from, 1)[0];
                            const adjusted = from < targetIndex ? targetIndex - 1 : targetIndex;
                            panel.templateElements.splice(adjusted, 0, item);
                            if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                            render();
                            selectElement(item.id);
                        }
                    });
                });
                // ผูก dragstart ให้ child สามารถลากจัดตำแหน่งได้
                div.querySelectorAll('.canvas-element[data-child-id]').forEach(card => {
                    const pid = card.getAttribute('data-parent-id');
                    const handle = card.querySelector('.drag-handle-child');
                    if (handle) {
                        handle.draggable = true;
                        handle.addEventListener('dragstart', (ev) => {
                            const cid = card.getAttribute('data-child-id');
                            ev.dataTransfer.setData('move-child', cid);
                            ev.dataTransfer.setData('move-child-parent', pid);
                            ev.dataTransfer.effectAllowed = 'move';
                            card.classList.add('opacity-50');
                        });
                        handle.addEventListener('dragend', () => {
                            card.classList.remove('opacity-50');
                            document.querySelectorAll('.canvas-element.drop-over').forEach(n => n.classList.remove('drop-over'));
                            if (typeof window.clearInsertIndicator === 'function') window.clearInsertIndicator();
                        });
                    }
                    // dragover/drop บนการ์ด เพื่อเลือกก่อน/หลัง
                    card.addEventListener('dragover', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        card.classList.add('drop-over');
                        const rect = card.getBoundingClientRect();
                        const before = ev.clientY < (rect.top + rect.height/2);
                        const container = card.parentElement;
                        if (container && typeof window.placeInsertIndicatorAtIn === 'function') {
                            const cards = Array.from(container.children).filter(n => n.classList && n.classList.contains('canvas-element'));
                            const idx = cards.findIndex(n => n === card);
                            const target = before ? idx : (idx + 1);
                            window.placeInsertIndicatorAtIn(container, target);
                            container.dataset.insertIndex = String(target);
                        }
                    });
                    card.addEventListener('dragleave', () => {
                        card.classList.remove('drop-over');
                    });
                    card.addEventListener('drop', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        card.classList.remove('drop-over');
                        const container = card.parentElement;
                        const idxStr = container ? container.dataset.insertIndex : undefined;
                        const idx = typeof idxStr !== 'undefined' ? parseInt(idxStr,10) : undefined;
                        if (typeof window.clearInsertIndicator === 'function') window.clearInsertIndicator();
                        if (!container) return;
                        const panelId = card.getAttribute('data-parent-id');
                        const type = ev.dataTransfer.getData('type');
                        if (type) {
                            if (typeof addChildElementAtIndex === 'function' && typeof idx === 'number') {
                                addChildElementAtIndex(panelId, type, idx);
                            } else {
                                addChildElement(panelId, type);
                            }
                            return;
                        }
                        const movedChild = ev.dataTransfer.getData('move-child');
                        const movedParent = ev.dataTransfer.getData('move-child-parent');
                        if (movedChild && movedParent === panelId) {
                            const panel = findElementRecursive(panelId);
                            if (!panel || !panel.templateElements) return;
                            const from = panel.templateElements.findIndex(c => c.id === movedChild);
                            if (from === -1) return;
                            const targetIndex = (typeof idx === 'number') ? idx : panel.templateElements.length;
                            const item = panel.templateElements.splice(from, 1)[0];
                            const adjusted = from < targetIndex ? targetIndex - 1 : targetIndex;
                            panel.templateElements.splice(adjusted, 0, item);
                            if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                            render();
                            selectElement(item.id);
                        }
                    });
                });
                return;
            } else {
                // Skip Logic badge - แสดงเมื่อมี skip rules
                const skipBadge = (el.skipRules && el.skipRules.length > 0) ? 
                    `<span class="inline-flex items-center gap-1 px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded-full" title="มีเงื่อนไขข้ามหน้า"><i data-lucide="git-branch" class="w-3 h-3"></i>Logic</span>` : '';
                
                content += `
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-start gap-3 min-w-0 flex-1">
                  ${headerBadge}
                  <h4 class="font-medium text-gray-800 text-lg flex-1 min-w-0 break-words whitespace-normal [overflow-wrap:anywhere]">${el.label || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</h4>
                  ${skipBadge}
                </div>
              <div class="opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition flex gap-2 items-center">
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Up" onclick="moveCard('${el.id}','up', event)">&#9650;</button>
                <button class="p-1 hover:bg-gray-100 rounded text-gray-500" title="Move Down" onclick="moveCard('${el.id}','down', event)">&#9660;</button>
                <button class="p-1 hover:bg-red-50 rounded text-red-500" onclick="deleteElement('${el.id}', event)" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </div>
            </div>
          `;

                content += (el.placeholder ? `<p class="pl-9 text-sm text-gray-500 mb-3 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(el.placeholder)}</p>` : '');
                content += `<div class="pl-9 pointer-events-none opacity-80">`;
            }

            if (el.type === 'text') {
                content +=
                    `<input type="text" class="w-full border-b border-gray-300 py-2 bg-transparent text-gray-600 placeholder-gray-300" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled>`;
            } else if (el.type === 'textarea') {
                content +=
                    `<textarea class="w-full border border-gray-300 rounded-md p-3 bg-gray-50 text-gray-600 placeholder-gray-300" rows="3" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" disabled></textarea>`;
            } else if (el.type === 'select') {
                const selOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                    .join('') : '<option>กรุณาเลือก...</option>';
                content +=
                    `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" disabled>${selOpts}</select><i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400"></i></div>`;
            } else if (el.type === 'multiselect') {
                const msOpts = (el.options || []).length ? (el.options || []).map(o => `<option>${o}</option>`)
                    .join('') : '<option>ตัวเลือก 1</option><option>ตัวเลือก 2</option>';
                content +=
                    `<div class="relative"><select class="w-full border border-gray-300 rounded-md py-2 px-3 bg-white appearance-none" multiple disabled>${msOpts}</select></div>`;
            } else if (el.type === 'radio') {
                content += `<div class="space-y-3">`;
                (el.options || []).forEach(function(opt) {
                    content +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            } else if (el.type === 'checkbox') {
                content += `<div class="space-y-3">`;
                (el.options || []).forEach(function(opt) {
                    content +=
                        `<div class="flex items-center gap-3"><div class="w-5 h-5 rounded border border-gray-300 flex items-center justify-center"></div><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            } else if (el.type === 'image') {
                // Logic for Width, Height, Columns and Fit
                const wStyle = el.imageWidth ? `width:${el.imageWidth}px;` : ''; 
                const hStyle = el.imageHeight ? `height:${el.imageHeight}px;` : '';
                const containerStyle = wStyle + hStyle;
                
                // Determine grid columns
                let gridColsClass = 'grid-cols-2 md:grid-cols-3'; // default
                if (el.imageCols) {
                    gridColsClass = `grid-cols-${el.imageCols}`;
                }
                
                // Aspect ratio: use only if no width AND no height specified
                let aspectClass = (!el.imageWidth && !el.imageHeight) ? 'aspect-video' : '';
                
                // Image dimensions: use h-full only if container has height, otherwise use h-auto
                const imgHeightClass = el.imageHeight ? 'h-full' : 'h-auto';
                
                const fitClass = el.imageFit ? `object-${el.imageFit}` : 'object-cover';

                if (el.displayOnly) {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                    <div class="block">
                      <div class="${aspectClass} rounded border overflow-hidden" style="${containerStyle}">
                        <img src="${src}" alt="${el.alt||''}" class="w-full ${imgHeightClass} ${fitClass}" />
                      </div>
                    </div>
                  `).join('');
                        content += `<div class="grid ${gridColsClass} gap-3">${imgs}</div>`;
                        if (el.caption) content +=
                            `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        content +=
                            `<div class="grid ${gridColsClass} gap-4"><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                } else {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                    <label class="cursor-pointer block">
                      <input type="radio" name="${el.id||el.name}" value="${i}" class="sr-only peer">
                      <div class="${aspectClass} rounded border overflow-hidden" style="${containerStyle}">
                        <img src="${src}" alt="${el.alt||''}" class="w-full ${imgHeightClass} ${fitClass}" />
                      </div>
                    </label>
                  `).join('');
                        content += `<div class="grid ${gridColsClass} gap-3">${imgs}</div>`;
                        if (el.caption) content +=
                            `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        content +=
                            `<div class="grid ${gridColsClass} gap-4"><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                }
            } else if (el.type === 'video') {
                const emb = toYouTubeEmbed(el.videoUrl || '');
                if (emb) content +=
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                else content +=
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            } else if (el.type === 'rating') {
                let chips = '';
                const start = el.start || 1;
                const max = el.max || (start + 4);
                for (let i = start; i <= max; i++) {
                    chips +=
                        `<div class="px-1"><div class="w-12 h-12 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 font-medium">${i}</div></div>`;
                }
                content += `<div class="flex items-center justify-center gap-3">${chips}</div>`;
            } else if (el.type === 'slider') {
                content +=
                    `<div class="w-full pt-4 pb-2"><div class="h-2 bg-gray-200 rounded-full relative"><div class="absolute left-1/2 w-4 h-4 bg-blue-600 rounded-full -top-1 border-2 border-white shadow"></div></div><div class="flex justify-between text-xs text-gray-400 mt-2"><span>${el.min || 0}</span><span>${el.max || 100}</span></div></div>`;
            } else if (el.type === 'boolean') {
                content +=
                    `<div class="flex items-center gap-6"><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.trueLabel || 'ใช่'}</span></label><label class="flex items-center gap-2"><div class="w-5 h-5 rounded-full border border-gray-300"></div> <span>${el.falseLabel || 'ไม่ใช่'}</span></label></div>`;
            } else if (el.type === 'file') {
                content +=
                    `<div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-400 bg-gray-50"><i data-lucide="upload-cloud" class="w-8 h-8 mb-2"></i><span>ลากไฟล์มาวาง หรือ คลิกเพื่ออัปโหลด</span></div>`;
            } else if (el.type === 'ranking') {
                content += `<div class="space-y-2" data-panel-container="${el.id}">`;
                (el.options || ['Item A', 'Item B', 'Item C']).forEach((opt, i) => {
                    content +=
                        `<div class="flex items-center gap-3 p-3 bg-gray-50 border border-gray-200 rounded"><i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400"></i><span class="text-gray-600">${opt}</span></div>`;
                });
                content += `</div>`;
            }

            content += `</div>`;

            div.innerHTML = content;
            dropZone.appendChild(div);

            // ผูก event สำหรับ heading ที่เป็น contenteditable: อัพเดตค่า label ทันที
            if (el.type === 'heading') {
                const headingNode = div.querySelector('.heading-edit');
                if (headingNode) {
                    headingNode.addEventListener('keydown', (ev) => {
                        if (ev.key === 'Enter') {
                            ev.preventDefault();
                            headingNode.blur();
                        }
                    });

                    headingNode.addEventListener('input', (ev) => {
                        const id = headingNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = headingNode.textContent.trim();
                        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                        if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
                    });

                    headingNode.addEventListener('blur', () => {
                        const id = headingNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = headingNode.textContent.trim();
                        render();
                        selectElement(el.id);
                    });
                }
            }

            if (el.type === 'textblock') {
                const textNode = div.querySelector('.textblock-edit');
                if (textNode) {
                    textNode.addEventListener('keydown', (ev) => {
                        if (ev.key !== 'Enter') return;
                        if (ev.shiftKey) {
                            ev.preventDefault();
                            let inserted = false;
                            try {
                                inserted = !!document.execCommand('insertLineBreak');
                                if (!inserted) inserted = !!document.execCommand('insertHTML', false, '<br>');
                            } catch (e) {}
                            if (!inserted) {
                                const sel = window.getSelection ? window.getSelection() : null;
                                if (!sel || sel.rangeCount === 0) return;
                                const range = sel.getRangeAt(0);
                                const br = document.createElement('br');
                                range.deleteContents();
                                range.insertNode(br);
                                range.setStartAfter(br);
                                range.setEndAfter(br);
                                sel.removeAllRanges();
                                sel.addRange(range);
                            }
                            return;
                        }
                        ev.preventDefault();
                        textNode.blur();
                    });

                    textNode.addEventListener('input', () => {
                        const id = textNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = (textNode.innerText || '').trim();
                        if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty();
                        if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
                    });

                    textNode.addEventListener('blur', () => {
                        const id = textNode.dataset.id;
                        const s = state.elements.find(x => x.id === id);
                        if (s) s.label = (textNode.innerText || '').trim();
                        render();
                        selectElement(el.id);
                    });
                }
            }

            // ถ้ามี drag-handle ให้ตั้งค่า draggable และโพรเซสการลาก
            const cardHandle = div.querySelector('.drag-handle');
            if (cardHandle) {
                cardHandle.draggable = true;
                cardHandle.addEventListener('dragstart', (ev) => {
                    ev.dataTransfer.setData('move-card', el.id);
                    ev.dataTransfer.effectAllowed = 'move';
                    div.classList.add('opacity-50');
                });
                cardHandle.addEventListener('dragend', () => {
                    div.classList.remove('opacity-50');
                    document.querySelectorAll('.canvas-element.drop-over').forEach(n => n.classList
                        .remove('drop-over'));
                });
            }
        });
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
        try {
            if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
        } catch (err) {}
    }
</script>
