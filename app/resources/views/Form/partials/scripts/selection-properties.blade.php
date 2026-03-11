{{--
/**
 * ===========================================================================================
 * ไฟล์: selection-properties.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์ควบคุมแผง Properties (ด้านขวา) ของตัวสร้างแบบสอบถาม
 *
 * ทำไมต้องมี: เมื่อผู้ใช้คลิกเลือกคำถามบน canvas ต้องมีตัวควบคุมที่:
 *    1. แสดงข้อมูลคำถามที่เลือกในช่อง input ของแผงขวา
 *    2. รับค่าที่ผู้ใช้แก้ไข แล้วอัปเดตกลับไปยัง state.elements
 *    3. เรียก render() เพื่อให้ canvas แสดงผลตามค่าใหม่
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ properties-sidebar.blade.php (UI) และ survey-state.blade.php (ข้อมูล)
 *
 * หลักการทำงาน:
 *    - selectElement(id): ค้นหาคำถามจาก state แล้วเติมค่าลงช่อง input
 *    - Event listeners: เมื่อ input เปลี่ยน ให้อัปเดต state แล้ว render()
 *    - แยกการจัดการตาม type: radio/checkbox มี options, rating มี start/max, ฯลฯ
 *
 * ฟังก์ชันหลัก:
 *    - findPanelForId(id): หา panel ที่ครอบคำถามนี้อยู่
 *    - selectElement(id): เลือกคำถามและแสดงค่าใน Properties panel
 *    - deleteElement(id): ลบคำถาม
 *    - moveCard(id, dir): เลื่อนลำดับคำถาม
 *    - moveOption(elId, idx, dir): เลื่อนลำดับตัวเลือก
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ฟังก์ชันค้นหา Panel
     * ===========================================================================================
     * คืออะไร: ไฟล์นี้ควบคุมแผง Properties (ด้านขวา) ของตัวแก้แบบฟอร์ม
     * 
     * ทำไมต้องมี:
     *    - เลือก element ที่อยู่บน canvas และแสดง/แก้ไขคุณสมบัติ
     *    - ผูกค่า input ในแผงเข้ากับโครงข้อมูล state.elements
     *    - จัดการกลุ่มพิเศษ (options, rating, slider, image, video, paneldynamic)
     *
     * หลักการ:
     *    - แยกการหา element กับการอัพเดต UI ออกจากกัน (find* functions + render())
     *    - อัพเดตข้อมูลทันทีแล้วเรียก render() เพื่อให้ preview และ JSON สอดคล้องกัน
     *    - ป้องกันกรณีไม่มีการเลือก (ซ่อน panel และปิดปุ่ม FAB)
     */

    // หา paneldynamic ที่ครอบ element ปัจจุบันไว้
    // ทำไมต้องมี: เพราะ element ภายใน panel ต้องอัปเดตการตั้งค่าของ panel ที่ครอบอยู่
    // วิธีทำงาน: เรียก helper ที่คืนทั้ง el และ parent แล้ววนขึ้นไปหา parent.type === 'paneldynamic'
    function findPanelForId(id) {
        const found = findElementRecursiveWithParent(id);
        if (!found) return null;
        if (found.el && found.el.type === 'paneldynamic') return found.el;
        let parent = found.parent;
        while (parent) {
            if (parent.type === 'paneldynamic') return parent;
            const p = findElementRecursiveWithParent(parent.id);
            parent = p ? p.parent : null;
        }
        return null;
    }

    function markDirty() { if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty(); }

    /*
     * ===========================================================================================
     * ส่วนที่ 2: ฟังก์ชัน selectElement - เลือกคำถามและแสดงค่าใน Properties panel
     * ===========================================================================================
     * คืออะไร: ฟังก์ชันหลักที่เรียกเมื่อผู้ใช้คลิกเลือกคำถามบน canvas
     *
     * ทำไมต้องมี: เพื่อให้ผู้ใช้แก้ไขค่า label, placeholder, options ฯลฯ
     *            และให้ข้อมูลใน state อัปเดตตามทันที
     *
     * วิธีทำงาน:
     *    1. หา element จาก id โดยใช้ findElementRecursiveWithParent
     *    2. ถ้าไม่พบ: ซ่อน panel และปิดปุ่ม FAB
     *    3. ถ้าพบ: เติมค่าลงช่อง input ต่างๆ (propId, propLabel, propPlaceholder ฯลฯ)
     *    4. แสดง/ซ่อนกลุ่ม input ตาม type (เช่น rating แสดง ratingGroup)
     *    5. ผูก event listener สำหรับ panel settings
     *
     * พารามิเตอร์:
     *    - id: รหัสของคำถามที่ต้องการเลือก (string เช่น 'q_abc123')
     */
    function selectElement(id) {
        selectedId = id;
        const found = findElementRecursiveWithParent(id);
        if (!found || !found.el) {
            propertiesPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
            // Hide FAB properties button when nothing selected
            if (typeof updateFabPropertiesVisibility === 'function') {
                updateFabPropertiesVisibility(false);
            }
            return;
        }

        const el = found.el;
        const propLabelMultiline = document.getElementById('propLabelMultiline');
        const parent = found.parent;
        const list = found.list;
        propertiesPanel.classList.remove('hidden');
        noSelection.classList.add('hidden');
        
        // Show FAB properties button when element is selected
        if (typeof updateFabPropertiesVisibility === 'function') {
            updateFabPropertiesVisibility(true);
        }

        propId.textContent = el.id;
        if (el.type === 'textblock' && propLabelMultiline) {
            propLabel.classList.add('hidden');
            propLabelMultiline.classList.remove('hidden');
            propLabelMultiline.value = el.label || '';
        } else if (propLabelMultiline) {
            propLabel.classList.remove('hidden');
            propLabelMultiline.classList.add('hidden');
            propLabel.value = el.label;
        } else {
            propLabel.value = el.label;
        }

        propPlaceholder.value = el.placeholder || '';
        propPlaceholderGroup.classList.remove('hidden');
        propRequired.checked = !!el.required;
        propRequired.disabled = false;

        /*
         * ส่วน 2.1: จัดการกลุ่ม Options (ตัวเลือก)
         * คืออะไร: แสดง editor สำหรับแก้ไขตัวเลือกของคำถามประเภทเลือกตอบ
         * ทำไม: คำถาม radio, checkbox, select, multiselect, ranking ต้องมีตัวเลือกให้ผู้ตอบเลือก
         * เมื่อไหร่: เมื่อ type อยู่ในรายการที่กำหนด
         */
        if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(el.type)) {
            optionsGroup.classList.remove('hidden');
            renderOptionsEditor(el);
        } else {
            optionsGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.2: จัดการกลุ่ม Rating (คะแนน)
         * คืออะไร: แสดงตัวควบคุมสำหรับกำหนดช่วงคะแนน (เริ่มต้น-สิ้นสุด)
         * ทำไม: คำถามให้คะแนนต้องกำหนดได้ว่าเริ่มจากเลขอะไร ถึงเลขอะไร
         * ตัวอย่าง: start=1, max=5 จะแสดงปุ่ม 1,2,3,4,5
         */
        if (el.type === 'rating') {
            ratingGroup.classList.remove('hidden');
            // ดึงค่าเริ่มต้น (start) และค่าสูงสุด (max)
            const start = el.start || 1;
            const max = (typeof el.max === 'number') ? el.max : (start + 4);
            // compute count and clamp
            const rawCount = max - start + 1;
            const count = Math.max(1, Math.min(6, rawCount)); // จำกัดจำนวนปุ่ม 1–6 เพื่อไม่ให้ UI ล้น
            propRatingStart.value = start;
            propRatingCount.value = count;
            propRatingMax.textContent = String(start + count - 1);

            // wire inputs (replace previous handlers)
            propRatingStart.onchange = function(ev) {
                const s = Math.max(1, parseInt(this.value || '1'));
                el.start = s;
                const maxAllowedCount = 6;
                let c = Math.max(1, Math.min(maxAllowedCount, parseInt(propRatingCount.value || '1')));
                propRatingCount.value = c;
                el.max = s + c - 1;
                markDirty();
                render();
                selectElement(el.id);
            };

            propRatingCount.onchange = function(ev) {
                const cIn = Math.max(1, Math.min(6, parseInt(this.value || '1')));
                const s = el.start || 1;
                const maxAllowedCount = 6;
                const c = Math.min(cIn, maxAllowedCount); // ป้องกันการป้อนค่ามากเกินไป
                this.value = c;
                el.max = s + c - 1;
                markDirty();
                render();
                selectElement(el.id);
            };
        } else {
            ratingGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.3: จัดการกลุ่ม Slider (แถบเลื่อน)
         * คืออะไร: แสดงค่า min, max, step สำหรับคำถามแบบแถบเลื่อน
         * ทำไม: ผู้สร้างต้องกำหนดช่วงค่าได้ เช่น 0-100 หรือ 1-10
         */
        if (el.type === 'slider') {
            sliderGroup.classList.remove('hidden');
            // แสดงค่าปัจจุบันของ min, max, step
            propSliderMin.textContent = String(el.min ?? 0);
            propSliderMax.textContent = String(el.max ?? 100);
            propSliderStep.textContent = String(el.step ?? 1);
        } else {
            sliderGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.4: จัดการกลุ่ม Image (รูปภาพ)
         * คืออะไร: แสดง preview รูปภาพที่อัปโหลดแล้ว พร้อมปุ่มลบ
         * ทำไม: ผู้สร้างต้องเห็นรูปที่อัปโหลดและลบได้ถ้าต้องการ
         * ข้อมูล: รูปภาพถูกเก็บเป็น array ของ URL ใน el.options
         */
        if (el.type === 'image' || el.type === 'image_display') {
            imageUploadGroup.classList.remove('hidden');
            el.options = el.options || [];

            // Populate new settings
            const imgWidth = document.getElementById('propImageWidth');
            const imgHeight = document.getElementById('propImageHeight');
            const imgCols = document.getElementById('propImageCols');
            const imgFit = document.getElementById('propImageFit');
            if(imgWidth) imgWidth.value = el.imageWidth || '';
            if(imgHeight) imgHeight.value = el.imageHeight || '';
            if(imgCols) imgCols.value = el.imageCols || '';
            if(imgFit) imgFit.value = el.imageFit || 'cover';

            propImagePreview.innerHTML = '';
            el.options.forEach((src, idx) => {
                const wrap = document.createElement('div');
                wrap.className = 'relative';
                wrap.innerHTML = `<img src="${src}" class="w-full h-20 object-cover rounded border" />`;
                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'absolute top-1 right-1 bg-white rounded-full p-1 shadow';
                del.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
                // เมื่อกดลบรูป: เอาออกจาก array แล้ว render ใหม่
                del.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    el.options.splice(idx, 1);
                    render();
                    selectElement(el.id);
                });
                wrap.appendChild(del);
                propImagePreview.appendChild(wrap);
            });
        } else {
            imageUploadGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.5: จัดการกลุ่ม Video (วิดีโอ YouTube)
         * คืออะไร: แสดงช่อง input สำหรับใส่ลิงก์ YouTube และ preview
         * ทำไม: ผู้สร้างต้องเห็นตัวอย่างวิดีโอก่อนบันทึก
         * วิธีการ: แปลง URL YouTube เป็น embed URL แล้วแสดงใน iframe
         */
        if (el.type === 'video') {
            videoGroup.classList.remove('hidden');
            propVideoUrl.value = el.videoUrl || '';
            // แปลง URL เป็น embed format สำหรับแสดง preview
            const embed = toYouTubeEmbed(el.videoUrl || '');
            propVideoPreview.innerHTML = embed ?
                `<div class="aspect-video rounded overflow-hidden border"><iframe src="${embed}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube แล้วดูตัวอย่างที่นี่</div>`;
        } else {
            videoGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.6: จัดการกรณี Heading (หัวข้อ/ข้อความ)
         * คืออะไร: ซ่อนตัวเลือกที่ไม่เกี่ยวข้องกับ heading
         * ทำไม: heading เป็นแค่ข้อความแสดง ไม่มี placeholder, required, options ฯลฯ
         */
        if (el.type === 'heading' || el.type === 'textblock') {
            propRequired.checked = false;                   // ไม่ต้องบังคับตอบ
            propRequired.disabled = true;                   // ปิดการแก้ไข
            optionsGroup.classList.add('hidden');           // ไม่มีตัวเลือก
            ratingGroup.classList.add('hidden');            // ไม่มีคะแนน
            sliderGroup.classList.add('hidden');            // ไม่มีแถบเลื่อน
            imageUploadGroup.classList.add('hidden');       // ไม่มีรูปภาพ
        }
        if (el.type === 'textblock') {
            propPlaceholderGroup.classList.add('hidden');
        }

        /*
         * ส่วน 2.7: จัดการกลุ่ม Panel Dynamic (ชุดคำถามซ้ำ)
         * คืออะไร: แสดงตัวเลือกสำหรับ panel ที่ทำซ้ำได้
         * ทำไม: paneldynamic มีคุณสมบัติพิเศษ เช่น:
         *    - panelCount: จำนวนชุดเริ่มต้น
         *    - allowAdd: อนุญาตให้ผู้ตอบเพิ่มชุดได้ไหม
         *    - allowRemove: อนุญาตให้ผู้ตอบลบชุดได้ไหม
         *    - addRowText: ข้อความบนปุ่มเพิ่มชุด
         */
        if (el.type === 'paneldynamic') {
            panelSettingsGroup.classList.remove('hidden');
            
            // ตั้งค่าเริ่มต้นถ้ายังไม่มี
            if (typeof el.panelCount === 'undefined') el.panelCount = 1;
            if (typeof el.allowAdd === 'undefined') el.allowAdd = true;
            if (typeof el.allowRemove === 'undefined') el.allowRemove = true;
            if (typeof el.addRowText === 'undefined') el.addRowText = 'เพิ่มชุดคำถาม';
            
            // แสดงค่าใน input
            propPanelCount.value = el.panelCount;
            propPanelAllowAdd.checked = el.allowAdd;
            propPanelAllowRemove.checked = el.allowRemove;
            propPanelAddRowText.value = el.addRowText;
        } else {
            panelSettingsGroup.classList.add('hidden');
        }

        // Render Skip Logic UI (if function is available from skip-logic.blade.php)
        if (typeof renderSkipLogicUI === 'function') {
            renderSkipLogicUI(el);
        }

        // ผูก input ของ panel settings เข้ากับโครงข้อมูลจริง
        propPanelCount?.addEventListener('change', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.panelCount = Math.max(1, parseInt(ev.target.value || '1'));
            markDirty();
            render();
        });
        propPanelAllowAdd?.addEventListener('change', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.allowAdd = !!ev.target.checked;
            markDirty();
            render();
        });
        propPanelAllowRemove?.addEventListener('change', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.allowRemove = !!ev.target.checked;
            markDirty();
            render();
        });
        propPanelAddRowText?.addEventListener('input', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.addRowText = ev.target.value;
            markDirty();
            render();
        });

        render();
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 3: ฟังก์ชันจัดการคำถาม (Delete, Move, Reorder)
     * ===========================================================================================
     */

    /**
     * deleteElement - ลบคำถามออกจากแบบสอบถาม
     * คืออะไร: ลบ element ตาม id ที่ระบุ
     * ทำไม: ผู้สร้างต้องสามารถลบคำถามที่ไม่ต้องการออกได้
     * วิธีการ: ค้นหาและลบจากทั้ง top-level และ templateElements
     */
    function deleteElement(id, e) {
        if (e) e.stopPropagation();
        function removeById(id) {
            const topIdx = state.elements.findIndex(x => x.id === id);
            if (topIdx !== -1) return state.elements.splice(topIdx, 1)[0];
            for (let i = 0; i < state.elements.length; i++) {
                const e = state.elements[i];
                if (e.templateElements && Array.isArray(e.templateElements)) {
                    const cIdx = e.templateElements.findIndex(c => c.id === id);
                    if (cIdx !== -1) return e.templateElements.splice(cIdx, 1)[0];
                }
                if (e.children && Array.isArray(e.children)) {
                    const cIdx = e.children.findIndex(c => c.id === id);
                    if (cIdx !== -1) return e.children.splice(cIdx, 1)[0];
                }
            }
            return null;
        }

        const removed = removeById(id);
        if (removed) {
            if (state.pages && state.pages[currentPageIndex]) {
                state.pages[currentPageIndex].elements = state.elements;
            }
            markDirty();
        }
        if (selectedId === id) selectedId = null;
        render();
        if (!selectedId) {
            propertiesPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
        }
    }

    /**
     * moveCard - เลื่อนลำดับคำถามขึ้น/ลง
     * คืออะไร: สลับตำแหน่งคำถามใน array
     * ทำไม: ให้ผู้สร้างจัดเรียงลำดับคำถามได้
     * พารามิเตอร์:
     *    - id: รหัสคำถาม
     *    - dir: ทิศทาง 'up' หรือ 'down'
     */
    function moveCard(id, dir, e) {
        if (e) e.stopPropagation();
        const idx = state.elements.findIndex(x => x.id === id);
        if (idx === -1) return;
        if (dir === 'up' && idx > 0) {
            const tmp = state.elements[idx - 1];
            state.elements[idx - 1] = state.elements[idx];
            state.elements[idx] = tmp;
            markDirty();
            render();
            selectElement(id);
        } else if (dir === 'down' && idx < state.elements.length - 1) {
            const tmp = state.elements[idx + 1];
            state.elements[idx + 1] = state.elements[idx];
            state.elements[idx] = tmp;
            markDirty();
            render();
            selectElement(id);
        }
    }

    /**
     * moveOption - เลื่อนลำดับตัวเลือกขึ้น/ลง
     * คืออะไร: สลับตำแหน่งตัวเลือกใน el.options
     * ทำไม: ให้ผู้สร้างจัดเรียงตัวเลือกได้
     * พารามิเตอร์:
     *    - elId: รหัสคำถาม
     *    - idx: ตำแหน่งตัวเลือกใน array
     *    - dir: ทิศทาง 'up' หรือ 'down'
     */
    function moveOption(elId, idx, dir, ev) {
        if (ev) ev.stopPropagation();
        const el = state.elements.find(x => x.id === elId);
        if (!el || !Array.isArray(el.options)) return;
        const len = el.options.length;
        if (dir === 'up' && idx > 0) {
            const tmp = el.options[idx - 1];
            el.options[idx - 1] = el.options[idx];
            el.options[idx] = tmp;
            markDirty();
            render();
            selectElement(elId);
        } else if (dir === 'down' && idx < len - 1) {
            const tmp = el.options[idx + 1];
            el.options[idx + 1] = el.options[idx];
            el.options[idx] = tmp;
            markDirty();
            render();
            selectElement(elId);
        }
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 4: Event Listeners สำหรับช่อง Input ใน Properties Panel
     * ===========================================================================================
     * คืออะไร: ผูกการเปลี่ยนค่าใน input เข้ากับข้อมูล state
     * ทำไม: เมื่อผู้ใช้พิมพ์ข้อความในช่อง label จะอัปเดต el.label ทันที
     */

    // เมื่อเปลี่ยน Label (ชื่อคำถาม)
    propLabel.addEventListener('input', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.label = e.target.value;
            markDirty();
            render();
            // keep properties panel in sync
            propId.textContent = el.id;
        }
    });

    const propLabelMultiline = document.getElementById('propLabelMultiline');
    if (propLabelMultiline) {
        propLabelMultiline.addEventListener('input', (e) => {
            const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
            const el = found ? found.el : null;
            if (el) {
                el.label = e.target.value;
                markDirty();
                render();
                propId.textContent = el.id;
            }
        });
    }

    // เมื่อเปลี่ยน Placeholder (ข้อความแนะนำ)
    propPlaceholder.addEventListener('input', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.placeholder = e.target.value;
            markDirty();
            render();
        }
    });

    // เมื่อเปลี่ยน Required (บังคับตอบหรือไม่)
    propRequired.addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.required = e.target.checked;
            markDirty();
            render();
        }
    });

    // เมื่อเปลี่ยน Image Width
    document.getElementById('propImageWidth').addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.imageWidth = e.target.value;
            markDirty();
            render();
        }
    });

    // เมื่อเปลี่ยน Image Fit
    document.getElementById('propImageFit').addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.imageFit = e.target.value;
            markDirty();
            render();
        }
    });

    // เมื่อเปลี่ยน Image Height
    document.getElementById('propImageHeight').addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.imageHeight = e.target.value;
            markDirty();
            render();
        }
    });

    // เมื่อเปลี่ยน Image Columns
    document.getElementById('propImageCols').addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.imageCols = e.target.value;
            markDirty();
            render();
        }
    });

</script>
