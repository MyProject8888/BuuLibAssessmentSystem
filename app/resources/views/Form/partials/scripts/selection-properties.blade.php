{{--
/**
 * ===========================================================================================
 * ไฟล์: selection-properties.blade.php
 * ===========================================================================================
 * คืออะไร: จัดการแผง Properties ด้านขวา (แก้ไขคุณสมบัติ element ที่เลือก)
 * 
 * ทำไมต้องมี: เมื่อผู้ใช้คลิกเลือก element บน canvas ต้องแสดง:
 *              - Label, Placeholder
 *              - Required checkbox
 *              - ตัวเลือก (สำหรับ radio/checkbox/select)
 *              - การตั้งค่าพิเศษ (rating, slider, image, video, panel)
 *              - Skip Logic rules
 * 
 * มาจากไหน: ถูกเรียกเมื่อคลิกที่ element บน canvas
 * 
 * ฟังก์ชันหลัก:
 *    - selectElement(id): เลือก element และแสดง properties
 *    - deleteElement(id): ลบ element
 *    - moveCard(id, dir): เลื่อนลำดับ element
 *    - moveOption(elId, idx, dir): เลื่อนลำดับตัวเลือก
 *    - findPanelForId(id): หา panel ที่ครอบ element อยู่
 * 
 * Event Listeners:
 *    - propLabel: อัพเดต label เมื่อพิมพ์
 *    - propPlaceholder: อัพเดต placeholder เมื่อพิมพ์
 *    - propRequired: อัพเดต required checkbox
 */
--}}

<script>
    // ===========================================================================================
    // ส่วนที่ 1: ฟังก์ชันค้นหา Panel
    // ===========================================================================================
    
    /**
     * หา paneldynamic ที่ครอบ element ปัจจุบันไว้
     * ทำไมต้องมี: element ภายใน panel ต้องอัปเดตการตั้งค่าของ panel ที่ครอบอยู่
     */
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

    // เลือก element เพื่อแสดงค่าใน Properties panel
    // ทำไม: เพื่อให้ผู้ใช้แก้ค่า label/placeholder/options และให้ข้อมูลใน state อัปเดตตาม
    // วิธี: หา element ที่ถูกเลือก แล้วเติมค่า input ต่าง ๆ ใน panel จาก `el` จากนั้นผูก event listener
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
        const parent = found.parent;
        const list = found.list;
        propertiesPanel.classList.remove('hidden');
        noSelection.classList.add('hidden');
        
        // Show FAB properties button when element is selected
        if (typeof updateFabPropertiesVisibility === 'function') {
            updateFabPropertiesVisibility(true);
        }

        propId.value = el.id;
        propLabel.value = el.label;

        propPlaceholder.value = el.placeholder || '';
        propPlaceholderGroup.classList.remove('hidden');
        propRequired.checked = !!el.required;
        propRequired.disabled = false;

        // ถ้าเป็น element ที่มีตัวเลือก ให้แสดง editor ของตัวเลือก
        // ทำไม: เพื่อให้แก้ข้อความตัวเลือกได้ทันทีและเก็บลงใน `el.options`
        if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(el.type)) {
            optionsGroup.classList.remove('hidden');
            renderOptionsEditor(el);
        } else {
            optionsGroup.classList.add('hidden');
        }

        if (el.type === 'rating') {
            ratingGroup.classList.remove('hidden');
            const start = el.start || 1;
            const max = (typeof el.max === 'number') ? el.max : (start + 4);
            // compute count and clamp
            const rawCount = max - start + 1;
            const count = Math.max(1, Math.min(6, rawCount));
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
                render();
                selectElement(el.id);
            };

            propRatingCount.onchange = function(ev) {
                const cIn = Math.max(1, Math.min(6, parseInt(this.value || '1')));
                const s = el.start || 1;
                const maxAllowedCount = 6;
                const c = Math.min(cIn, maxAllowedCount);
                this.value = c;
                el.max = s + c - 1;
                render();
                selectElement(el.id);
            };
        } else {
            ratingGroup.classList.add('hidden');
        }

        if (el.type === 'slider') {
            sliderGroup.classList.remove('hidden');
            propSliderMin.textContent = String(el.min ?? 0);
            propSliderMax.textContent = String(el.max ?? 100);
            propSliderStep.textContent = String(el.step ?? 1);
        } else {
            sliderGroup.classList.add('hidden');
        }

        // จัดการกรณี image: แสดง preview ของภาพและปุ่มลบ
        // เพราะภาพถูกเก็บเป็น array ใน `el.options`
        if (el.type === 'image') {
            imageUploadGroup.classList.remove('hidden');
            el.options = el.options || [];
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

        if (el.type === 'video') {
            videoGroup.classList.remove('hidden');
            propVideoUrl.value = el.videoUrl || '';
            const embed = toYouTubeEmbed(el.videoUrl || '');
            propVideoPreview.innerHTML = embed ?
                `<div class="aspect-video rounded overflow-hidden border"><iframe src="${embed}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube แล้วดูตัวอย่างที่นี่</div>`;
        } else {
            videoGroup.classList.add('hidden');
        }

        if (el.type === 'heading') {
            propPlaceholderGroup.classList.add('hidden');
            propRequired.checked = false;
            propRequired.disabled = true;
            optionsGroup.classList.add('hidden');
            ratingGroup.classList.add('hidden');
            sliderGroup.classList.add('hidden');
            imageUploadGroup.classList.add('hidden');
        }

        // ถ้าเป็น paneldynamic ให้แสดงการตั้งค่า panel (จำนวนชุด, เพิ่ม/ลบ)
        // เพราะ paneldynamic มีพฤติกรรมและ properties เฉพาะ เช่น panelCount, allowAdd
        if (el.type === 'paneldynamic') {
            panelSettingsGroup.classList.remove('hidden');
            propPanelCount.value = el.panelCount || 1;
            propPanelAllowAdd.checked = !!el.allowAdd;
            propPanelAllowRemove.checked = !!el.allowRemove;
            propPanelAddRowText.value = el.addRowText || el.addRowText === '' ? el.addRowText : (el.addRowText ?? el
                .addRowText) || (el.addRowText = (el.addRowText || 'เพิ่มชุดคำถาม'));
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
            render();
        });
        propPanelAllowAdd?.addEventListener('change', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.allowAdd = !!ev.target.checked;
            render();
        });
        propPanelAllowRemove?.addEventListener('change', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.allowRemove = !!ev.target.checked;
            render();
        });
        propPanelAddRowText?.addEventListener('input', (ev) => {
            const p = findPanelForId(selectedId) || findElementRecursive(selectedId);
            if (!p) return;
            p.addRowText = ev.target.value;
            render();
        });

        render();
    }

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
        }
        if (selectedId === id) selectedId = null;
        render();
        if (!selectedId) {
            propertiesPanel.classList.add('hidden');
            noSelection.classList.remove('hidden');
        }
    }

    function moveCard(id, dir, e) {
        if (e) e.stopPropagation();
        const idx = state.elements.findIndex(x => x.id === id);
        if (idx === -1) return;
        if (dir === 'up' && idx > 0) {
            const tmp = state.elements[idx - 1];
            state.elements[idx - 1] = state.elements[idx];
            state.elements[idx] = tmp;
            render();
            selectElement(id);
        } else if (dir === 'down' && idx < state.elements.length - 1) {
            const tmp = state.elements[idx + 1];
            state.elements[idx + 1] = state.elements[idx];
            state.elements[idx] = tmp;
            render();
            selectElement(id);
        }
    }

    function moveOption(elId, idx, dir, ev) {
        if (ev) ev.stopPropagation();
        const el = state.elements.find(x => x.id === elId);
        if (!el || !Array.isArray(el.options)) return;
        const len = el.options.length;
        if (dir === 'up' && idx > 0) {
            const tmp = el.options[idx - 1];
            el.options[idx - 1] = el.options[idx];
            el.options[idx] = tmp;
            render();
            selectElement(elId);
        } else if (dir === 'down' && idx < len - 1) {
            const tmp = el.options[idx + 1];
            el.options[idx + 1] = el.options[idx];
            el.options[idx] = tmp;
            render();
            selectElement(elId);
        }
    }

    propLabel.addEventListener('input', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.label = e.target.value;
            render();
            // keep properties panel in sync
            propId.value = el.id;
        }
    });

    propPlaceholder.addEventListener('input', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.placeholder = e.target.value;
            render();
        }
    });

    propRequired.addEventListener('change', (e) => {
        const found = findElementRecursiveWithParent(selectedId) || { el: findElementRecursive(selectedId) };
        const el = found ? found.el : null;
        if (el) {
            el.required = e.target.checked;
            render();
        }
    });
</script>
