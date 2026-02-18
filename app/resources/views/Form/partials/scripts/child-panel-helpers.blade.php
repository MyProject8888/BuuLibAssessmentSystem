{{--
/**
 * ===========================================================================================
 * ไฟล์: child-panel-helpers.blade.php
 * ===========================================================================================
 * คืออะไร: ฟังก์ชันช่วยจัดการ element ย่อยภายใน panel (templateElements)
 *
 * ทำไมต้องมี: panel มีโครงสร้างซ้อน (nested) ต้องมีฟังก์ชันเฉพาะสำหรับ:
 *    - เพิ่ม child element
 *    - เลื่อนลำดับ child
 *    - ลบ child
 *    - คัดลอก child
 *    - ย้าย element ไปใน panel
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ element-operations.blade.php
 *
 * ฟังก์ชันหลัก:
 *    - addChildElement(parentId, type): เพิ่ม child ใน panel
 *    - moveChild(parentId, childId, dir): เลื่อนลำดับ child
 *    - deleteChildElement(parentId, childId): ลบ child
 *    - duplicateChildElement(parentId, childId): คัดลอก child
 *    - moveCardToPanel(cardId, panelId): ย้าย element ไปใน panel
 *    - renderOptionsEditor(el): แสดง editor ตัวเลือก
 *
 * ส่วนเพิ่มเติม:
 *    - Rating controls: ควบคุมจำนวนคะแนน
 *    - Slider controls: ควบคุม min/max/step
 *    - Image upload: อัปโหลดรูปภาพ
 *    - Video URL: ใส่ลิงก์ YouTube
 *    - Search/Filter: ค้นหาในเครื่องมือและคำถาม
 */
--}}
<script>
    function markDirty() { if (typeof window.markSurveyDirty === 'function') window.markSurveyDirty(); }
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ฟังก์ชันจัดการ Child Element
     * ===========================================================================================
     */

    /**
     * addChildElement - เพิ่ม element ย่อยใน panel
     * คืออะไร: สร้าง element ใหม่และเพิ่มลง templateElements ของ panel
     * ทำไม: panel ต้องมีคำถามย่อยภายใน
     * พารามิเตอร์:
     *    - parentId: id ของ panel
     *    - type: ชนิดของคำถาม (default: 'text')
     */
    function addChildElement(parentId, type = 'text') {
        const parent = findElementRecursive(parentId);
        if (!parent) return;
        parent.templateElements = parent.templateElements || [];
        const child = {
            id: uid(),
            type,
            label: '',
            required: false,
            placeholder: '',
            options: []
        };
        if (type === 'text') child.label = '';
        if (type === 'heading') {
            child.label = '';
            child.isHeading = true;
        }
        if (type === 'textblock') {
            child.label = '';
            child.displayOnly = true;
        }
        if (type === 'textarea') child.label = '';
        if (type === 'rating') {
            child.label = '';
            child.start = 1;
            child.max = 5;
        }
        if (type === 'slider') {
            child.label = '';
            child.min = 0;
            child.max = 100;
            child.step = 1;
        }
        if (type === 'boolean') {
            child.label = '';
            child.trueLabel = 'ใช่';
            child.falseLabel = 'ไม่ใช่';
        }
        if (type === 'file') child.label = '';
        if (type === 'image') {
            child.label = '';
            child.imageFit = 'contain';
        }
        if (type === 'video') {
            child.label = '';
            child.displayOnly = true;
            child.videoUrl = '';
        }
        if (type === 'image_display') {
            child.type = 'image';
            child.label = '';
            child.displayOnly = true;
            child.options = [];
            child.imageFit = 'contain';
        }
        if (type === 'ranking') child.label = '';
        if (['radio', 'checkbox', 'select', 'multiselect', 'ranking'].includes(type)) child.options = ['ตัวเลือกที่ 1',
            'ตัวเลือกที่ 2'
        ];
        if (type === 'paneldynamic') {
            child.templateElements = [];
            child.panelCount = 1;
            child.addRowText = 'เพิ่มชุดคำถาม';
            child.isPanel = true;
        }
        parent.templateElements.push(child);
        markDirty();
        render();
        selectElement(child.id);
    }
    function addChildElementAtIndex(parentId, type = 'text', index = 0) {
        const parent = findElementRecursive(parentId);
        if (!parent) return;
        parent.templateElements = parent.templateElements || [];
        const child = {
            id: uid(),
            type,
            label: '',
            required: false,
            placeholder: '',
            options: []
        };
        if (type === 'text') child.label = '';
        if (type === 'heading') { child.label = ''; child.isHeading = true; }
        if (type === 'textblock') { child.label = ''; child.displayOnly = true; }
        if (type === 'textarea') child.label = '';
        if (type === 'rating') { child.label = ''; child.start = 1; child.max = 5; }
        if (type === 'slider') { child.label = ''; child.min = 0; child.max = 100; child.step = 1; }
        if (type === 'boolean') { child.label = ''; child.trueLabel = 'ใช่'; child.falseLabel = 'ไม่ใช่'; }
        if (type === 'file') child.label = '';
        if (type === 'image') { child.label = ''; child.imageFit = 'contain'; }
        if (type === 'video') { child.label = ''; child.displayOnly = true; child.videoUrl = ''; }
        if (type === 'image_display') { child.type = 'image'; child.label = ''; child.displayOnly = true; child.options = []; child.imageFit = 'contain'; }
        if (type === 'ranking') child.label = '';
        if (['radio','checkbox','select','multiselect','ranking'].includes(type)) child.options = ['ตัวเลือกที่ 1','ตัวเลือกที่ 2'];
        if (type === 'paneldynamic') { child.templateElements = []; child.panelCount = 1; child.addRowText = 'เพิ่มชุดคำถาม'; child.isPanel = true; }
        const at = Math.max(0, Math.min(index, parent.templateElements.length));
        parent.templateElements.splice(at, 0, child);
        markDirty();
        render();
        selectElement(child.id);
    }

    /**
     * moveChild - เลื่อนลำดับ child element ขึ้น/ลง
     * คืออะไร: สลับตำแหน่งใน templateElements
     * ทำไม: ให้ผู้สร้างจัดเรียงคำถามย่อยใน panel
     * พารามิเตอร์:
     *    - parentId: id ของ panel
     *    - childId: id ของ child ที่จะเลื่อน
     *    - dir: 'up' หรือ 'down'
     */
    function moveChild(parentId, childId, dir) {
        const parent = findElementRecursive(parentId);
        if (!parent || !parent.templateElements) return;
        const idx = parent.templateElements.findIndex(c => c.id === childId);
        if (idx === -1) return;
        if (dir === 'up' && idx > 0) {
            const tmp = parent.templateElements[idx - 1];
            parent.templateElements[idx - 1] = parent.templateElements[idx];
            parent.templateElements[idx] = tmp;
            markDirty();
            render();
            selectElement(childId);
        } else if (dir === 'down' && idx < parent.templateElements.length - 1) {
            const tmp = parent.templateElements[idx + 1];
            parent.templateElements[idx + 1] = parent.templateElements[idx];
            parent.templateElements[idx] = tmp;
            markDirty();
            render();
            selectElement(childId);
        }
    }

    /**
     * deleteChildElement - ลบ child element ออกจาก panel
     * คืออะไร: เอา child ออกจาก templateElements
     * ทำไม: ผู้สร้างต้องการลบคำถามย่อยที่ไม่ต้องการ
     */
    function deleteChildElement(parentId, childId, ev) {
        if (ev) ev.stopPropagation();
        const parent = findElementRecursive(parentId);
        if (!parent || !parent.templateElements) return;
        const idx = parent.templateElements.findIndex(c => c.id === childId);
        if (idx !== -1) {
            parent.templateElements.splice(idx, 1);
            markDirty();
        }
        render();
    }

    /**
     * duplicateChildElement - คัดลอก child element
     * คืออะไร: ทำสำเนา child และแทรกถัดไป
     * ทำไม: ให้ผู้สร้างคัดลอกคำถามย่อยได้เร็ว
     */
    // function duplicateChildElement(parentId, childId, ev) {
    //     if (ev) ev.stopPropagation();
    //     const parent = findElementRecursive(parentId);
    //     if (!parent || !parent.templateElements) return;
    //     const idx = parent.templateElements.findIndex(c => c.id === childId);
    //     if (idx === -1) return;
    //     const copy = JSON.parse(JSON.stringify(parent.templateElements[idx]));
    //     copy.id = uid();
    //     copy.label = (copy.label || '') + ' (Copy)';
    //     parent.templateElements.splice(idx + 1, 0, copy);
    //     render();
    //     selectElement(copy.id);
    // }

    /**
     * moveCardToPanel - ย้าย element ไปใน panel
     * คืออะไร: คัดลอก element และเพิ่มเป็น child ของ panel
     * ทำไม: เมื่อผู้ใช้ลาก element มาวางใน drop zone ของ panel
     * พารามิเตอร์:
     *    - cardId: id ของ element ที่ลาก
     *    - panelId: id ของ panel เป้าหมาย
     */
    function moveCardToPanel(cardId, panelId) {
        const src = findElementRecursive(cardId);
        if (!src) return;
        const panel = findElementRecursive(panelId);
        if (!panel) return;
        panel.templateElements = panel.templateElements || [];
        const clone = JSON.parse(JSON.stringify(src));
        clone.id = uid();
        if (clone.templateElements && Array.isArray(clone.templateElements)) {
            clone.templateElements = reIdTemplateElements(clone.templateElements);
        }
        panel.templateElements.push(clone);
        markDirty();
        render();
        selectElement(clone.id);
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 2: Rating Controls - ควบคุมจำนวนคะแนน
     * ===========================================================================================
     * คืออะไร: ปุ่มเพิ่ม/ลดจำนวนคะแนน
     * ทำไม: ให้ผู้สร้างกำหนดช่วงคะแนนได้ง่าย
     * ข้อจำกัด: สูงสุด 6 คะแนน, ต่ำสุด 1 คะแนน
     */
    if (ratingDecrease && ratingIncrease && propRatingMax) {
        ratingDecrease.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId) || {};
            if (!el || el.type !== 'rating') return;
            const start = el.start || 1;
            const curCount = (typeof el.max === 'number') ? (el.max - start + 1) : 5;
            const newCount = Math.max(1, curCount - 1);
            el.max = start + newCount - 1;
            markDirty();
            render();
            selectElement(el.id);
        });

        ratingIncrease.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId) || {};
            if (!el || el.type !== 'rating') return;
            const start = el.start || 1;
            const curCount = (typeof el.max === 'number') ? (el.max - start + 1) : 5;
                const maxAllowed = 6;
            const newCount = Math.min(maxAllowed, curCount + 1);
            el.max = start + newCount - 1;
            markDirty();
            render();
            selectElement(el.id);
        });
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 3: Slider Controls - ควบคุมค่า min/max/step
     * ===========================================================================================
     * คืออะไร: ปุ่มเพิ่ม/ลดค่า min, max, step ของ slider
     * ทำไม: ให้ผู้สร้างกำหนดช่วงค่าได้ง่าย
     */
    if (sliderGroup) {
        function updateSliderDisplays(el) {
            propSliderMin.textContent = String(el.min ?? 0);
            propSliderMax.textContent = String(el.max ?? 100);
            propSliderStep.textContent = String(el.step ?? 1);
        }

        const clampStep = (v) => Math.max(1, Math.floor(v));

        sliderMinDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.min = (el.min ?? 0) - 1;
            if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
            markDirty();
            render();
            selectElement(el.id);
        });

        sliderMinIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.min = (el.min ?? 0) + 1;
            if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
            markDirty();
            render();
            selectElement(el.id);
        });

        sliderMaxDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.max = (el.max ?? 100) - 1;
            if (el.max <= (el.min ?? 0)) el.max = (el.min ?? 0) + 1;
            markDirty();
            render();
            selectElement(el.id);
        });

        sliderMaxIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.max = (el.max ?? 100) + 1;
            markDirty();
            render();
            selectElement(el.id);
        });

        sliderStepDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.step = clampStep((el.step ?? 1) - 1);
            markDirty();
            render();
            selectElement(el.id);
        });

        sliderStepIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.step = clampStep((el.step ?? 1) + 1);
            markDirty();
            render();
            selectElement(el.id);
        });
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 4: Options Editor - แก้ไขตัวเลือก
     * ===========================================================================================
     * คืออะไร: แสดงรายการตัวเลือกที่แก้ไขได้
     * ทำไม: ให้ผู้สร้างเพิ่ม/ลบ/เรียงตัวเลือกได้
     * คุณสมบัติ:
     *    - ลากจัดเรียงตัวเลือกได้
     *    - แก้ไขข้อความตัวเลือก
     *    - ลบตัวเลือก
     */
    function renderOptionsEditor(el) {
        optionsList.innerHTML = '';
        el.options = el.options || [];
        el.options.forEach((opt, idx) => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 p-1 rounded';
            row.dataset.idx = idx;

            const dragHandle = document.createElement('span');
            dragHandle.className = 'px-2 text-gray-400 drag-handle cursor-grab';
            dragHandle.innerHTML = '&#9776;';
            dragHandle.draggable = true;
            dragHandle.addEventListener('dragstart', (e) => {
                e.dataTransfer.setData('text/plain', String(idx));
                row.classList.add('opacity-50');
                e.dataTransfer.effectAllowed = 'move';
            });
            dragHandle.addEventListener('dragend', () => {
                row.classList.remove('opacity-50');
                document.querySelectorAll('#optionsList .drag-over').forEach(n => n.classList.remove('drag-over'));
            });

            row.addEventListener('dragover', (e) => {
                e.preventDefault();
                row.classList.add('drag-over');
            });
            row.addEventListener('dragleave', () => {
                row.classList.remove('drag-over');
            });
            row.addEventListener('drop', (e) => {
                e.preventDefault();
                row.classList.remove('drag-over');
                const from = parseInt(e.dataTransfer.getData('text/plain'), 10);
                const to = idx;
                if (isNaN(from)) return;
                if (from === to) return;
                const value = el.options.splice(from, 1)[0];
                let insertAt = to;
                if (from < to) insertAt = to - 1;
                if (insertAt < 0) insertAt = 0;
                el.options.splice(insertAt, 0, value);
                markDirty();
                render();
                selectElement(el.id);
            });

            const input = document.createElement('input');
            input.type = 'text';
            input.value = opt;
            input.className = 'w-full px-3 py-2 border border-gray-300 rounded text-sm';
            input.addEventListener('input', (e) => {
                el.options[idx] = e.target.value;
                markDirty();
                render();
            });
            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'px-2 py-1 bg-red-50 text-red-600 rounded text-sm';
            del.textContent = 'ลบ';
            del.addEventListener('click', (ev) => {
                ev.stopPropagation();
                el.options.splice(idx, 1);
                markDirty();
                render();
                selectElement(el.id);
            });

            row.appendChild(dragHandle);
            row.appendChild(input);
            row.appendChild(del);
            optionsList.appendChild(row);
        });
    }

    /*
     * ปุ่มเพิ่มตัวเลือกใหม่
     * ทำไม: เพิ่มตัวเลือกว่างๆ แล้วให้ผู้สร้างแก้ไข
     */
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', () => {
            const el = state.elements.find(e => e.id === selectedId);
            if (!el) return;
            el.options = el.options || [];
            el.options.push('ตัวเลือกใหม่');
            markDirty();
            render();
            selectElement(el.id);
            setTimeout(() => {
                const inputs = optionsList.querySelectorAll('input');
                if (inputs.length) inputs[inputs.length - 1].focus();
            }, 50);
        });
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 5: Image Upload - อัปโหลดรูปภาพ
     * ===========================================================================================
     * คืออะไร: อัปโหลดรูปภาพไปเซิร์ฟเวอร์และเก็บ URL
     * ทำไม: คำถาม image ต้องมีรูปภาพให้เลือก
     */
    if (propImageFiles) {
        propImageFiles.addEventListener('change', async (e) => {
            const files = Array.from(e.target.files || []);
            if (!files.length) return;
            
            // Use recursive finding to support nested elements (e.g. inside panels)
            const found = findElementRecursiveWithParent(selectedId);
            if (!found || !found.el) return;
            const el = found.el;
            
            el.options = el.options || [];

            try {
                const uploads = files.map(async (file) => {
                    const fd = new FormData();
                    fd.append('file', file);
                    const res = await fetch('/upload-media', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: fd
                    });
                    if (!res.ok) throw new Error('Upload failed');
                    const data = await res.json();
                    return data.url;
                });

                const urls = await Promise.all(uploads);
                el.options = el.options.concat(urls);
                markDirty();
                render();
                selectElement(el.id);
                propImageFiles.value = '';
            } catch (err) {
                console.error('Upload error', err);
                alert('เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ');
            }
        });
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 6: Video URL Handler - จัดการ URL YouTube
     * ===========================================================================================
     * คืออะไร: เมื่อใส่ URL YouTube ให้แสดง preview ทันที
     * ทำไม: ผู้สร้างเห็นตัวอย่างวิดีโอก่อนบันทึก
     */
    if (propVideoUrl) {
        propVideoUrl.addEventListener('input', (ev) => {
            const fid = (propId.textContent || '').trim();
            const found = findElementRecursiveWithParent(fid);
            if (!found || !found.el) return;
            found.el.videoUrl = propVideoUrl.value.trim();
            const emb = toYouTubeEmbed(found.el.videoUrl || '');
            propVideoPreview.innerHTML = emb ?
                `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            markDirty();
            render();
            if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
        });
    }

    deleteBtn.addEventListener('click', () => deleteElement(selectedId));

    /*
     * ===========================================================================================
     * ส่วนที่ 7: Search/Filter - ค้นหาเครื่องมือและคำถาม
     * ===========================================================================================
     * คืออะไร: กรองค้นหาเครื่องมือใน toolbox และคำถามบน canvas
     * ทำไม: ช่วยให้หาเครื่องมือ/คำถามได้เร็วเมื่อมีเยอะ
     */
    const toolSearch = document.getElementById('toolSearch');    // ค้นหาใน toolbox
    const propSearch = document.getElementById('propSearch');    // ค้นหาใน canvas

    if (toolSearch) {
        toolSearch.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('.draggable-item').forEach(item => {
                const label = (item.textContent || '').trim().toLowerCase();
                if (!q || label.includes(q)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    if (propSearch) {
        propSearch.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('#dropZone .canvas-element').forEach(card => {
                const h = card.querySelector('h4');
                const txt = h ? h.textContent.trim().toLowerCase() : '';
                if (q && txt.includes(q)) {
                    card.classList.add('ring-2', 'ring-yellow-300');
                } else {
                    card.classList.remove('ring-2', 'ring-yellow-300');
                }
            });
            const first = document.querySelector('#dropZone .canvas-element.ring-2');
            if (first) first.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });
    }
</script>
