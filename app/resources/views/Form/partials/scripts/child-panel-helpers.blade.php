{{--
/**
 * ===========================================================================================
 * ไฟล์: child-panel-helpers.blade.php
 * ===========================================================================================
 * คืออะไร: ฟังก์ชันจัดการ element ย่อยภายใน Panel Dynamic
 * 
 * ทำไมต้องมี: Panel Dynamic เป็นคำถามแบบกลุ่มที่มีคำถามย่อยหลายข้อ
 *              ต้องมีฟังก์ชันเฉพาะสำหรับ:
 *              - เพิ่ม/ลบ/คัดลอก element ย่อย
 *              - เลื่อนลำดับขึ้น/ลง
 *              - จัดการ Rating/Slider controls
 *              - แก้ไข Options (ตัวเลือก)
 * 
 * มาจากไหน: ถูกเรียกเมื่อผู้ใช้ทำงานกับ Panel Dynamic ใน Form Builder
 * 
 * ฟังก์ชันหลัก:
 *    - addChildElement(parentId, type): เพิ่ม element ย่อยใน panel
 *    - moveChild(parentId, childId, dir): เลื่อนลำดับ element ย่อย
 *    - deleteChildElement(parentId, childId): ลบ element ย่อย
 *    - duplicateChildElement(parentId, childId): คัดลอก element ย่อย
 *    - moveCardToPanel(cardId, panelId): ย้าย card เข้า panel
 *    - renderOptionsEditor(el): แสดง UI แก้ไขตัวเลือก
 */
--}}

<script>
    // ===========================================================================================
    // ส่วนที่ 1: ฟังก์ชันจัดการ Child Elements ใน Panel
    // ===========================================================================================
    
    /**
     * เพิ่ม element ย่อยใน panel
     * @param parentId - ID ของ panel ที่จะเพิ่ม element เข้าไป
     * @param type - ประเภท element (text, radio, checkbox, rating ฯลฯ)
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
        if (type === 'image') child.label = '';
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
        render();
        selectElement(child.id);
    }

    function moveChild(parentId, childId, dir) {
        const parent = findElementRecursive(parentId);
        if (!parent || !parent.templateElements) return;
        const idx = parent.templateElements.findIndex(c => c.id === childId);
        if (idx === -1) return;
        if (dir === 'up' && idx > 0) {
            const tmp = parent.templateElements[idx - 1];
            parent.templateElements[idx - 1] = parent.templateElements[idx];
            parent.templateElements[idx] = tmp;
            render();
            selectElement(childId);
        } else if (dir === 'down' && idx < parent.templateElements.length - 1) {
            const tmp = parent.templateElements[idx + 1];
            parent.templateElements[idx + 1] = parent.templateElements[idx];
            parent.templateElements[idx] = tmp;
            render();
            selectElement(childId);
        }
    }

    function deleteChildElement(parentId, childId, ev) {
        if (ev) ev.stopPropagation();
        const parent = findElementRecursive(parentId);
        if (!parent || !parent.templateElements) return;
        const idx = parent.templateElements.findIndex(c => c.id === childId);
        if (idx !== -1) parent.templateElements.splice(idx, 1);
        render();
    }

    function duplicateChildElement(parentId, childId, ev) {
        if (ev) ev.stopPropagation();
        const parent = findElementRecursive(parentId);
        if (!parent || !parent.templateElements) return;
        const idx = parent.templateElements.findIndex(c => c.id === childId);
        if (idx === -1) return;
        const copy = JSON.parse(JSON.stringify(parent.templateElements[idx]));
        copy.id = uid();
        copy.label = (copy.label || '') + ' (Copy)';
        parent.templateElements.splice(idx + 1, 0, copy);
        render();
        selectElement(copy.id);
    }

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
        render();
        selectElement(clone.id);
    }

    // Rating controls handlers
    if (ratingDecrease && ratingIncrease && propRatingMax) {
        ratingDecrease.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId) || {};
            if (!el || el.type !== 'rating') return;
            const start = el.start || 1;
            const curCount = (typeof el.max === 'number') ? (el.max - start + 1) : 5;
            const newCount = Math.max(1, curCount - 1);
            el.max = start + newCount - 1;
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
            render();
            selectElement(el.id);
        });
    }

    // Slider button handlers
    if (sliderGroup) {
        // function updateSliderDisplays(el) {
        //     propSliderMin.textContent = String(el.min ?? 0);
        //     propSliderMax.textContent = String(el.max ?? 100);
        //     propSliderStep.textContent = String(el.step ?? 1);
        // }

        const clampStep = (v) => Math.max(1, Math.floor(v));

        sliderMinDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.min = (el.min ?? 0) - 1;
            if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
            render();
            selectElement(el.id);
        });

        sliderMinIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.min = (el.min ?? 0) + 1;
            if (el.min >= (el.max ?? 100)) el.min = (el.max ?? 100) - 1;
            render();
            selectElement(el.id);
        });

        sliderMaxDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.max = (el.max ?? 100) - 1;
            if (el.max <= (el.min ?? 0)) el.max = (el.min ?? 0) + 1;
            render();
            selectElement(el.id);
        });

        sliderMaxIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.max = (el.max ?? 100) + 1;
            render();
            selectElement(el.id);
        });

        sliderStepDecrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.step = clampStep((el.step ?? 1) - 1);
            render();
            selectElement(el.id);
        });

        sliderStepIncrease?.addEventListener('click', (ev) => {
            ev.stopPropagation();
            const el = state.elements.find(e => e.id === selectedId);
            if (!el || el.type !== 'slider') return;
            el.step = clampStep((el.step ?? 1) + 1);
            render();
            selectElement(el.id);
        });
    }

    // Dynamic options editor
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
                render();
                selectElement(el.id);
            });

            const input = document.createElement('input');
            input.type = 'text';
            input.value = opt;
            input.className = 'w-full px-3 py-2 border border-gray-300 rounded text-sm';
            input.addEventListener('input', (e) => {
                el.options[idx] = e.target.value;
                render();
            });
            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'px-2 py-1 bg-red-50 text-red-600 rounded text-sm';
            del.textContent = 'ลบ';
            del.addEventListener('click', (ev) => {
                ev.stopPropagation();
                el.options.splice(idx, 1);
                render();
                selectElement(el.id);
            });

            row.appendChild(dragHandle);
            row.appendChild(input);
            row.appendChild(del);
            optionsList.appendChild(row);
        });
    }

    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', () => {
            const el = state.elements.find(e => e.id === selectedId);
            if (!el) return;
            el.options = el.options || [];
            el.options.push('ตัวเลือกใหม่');
            render();
            selectElement(el.id);
            setTimeout(() => {
                const inputs = optionsList.querySelectorAll('input');
                if (inputs.length) inputs[inputs.length - 1].focus();
            }, 50);
        });
    }

    // Handle image uploads
    if (propImageFiles) {
        propImageFiles.addEventListener('change', async (e) => {
            const files = Array.from(e.target.files || []);
            if (!files.length) return;
            const el = state.elements.find(e => e.id === selectedId);
            if (!el) return;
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
                render();
                selectElement(el.id);
                propImageFiles.value = '';
            } catch (err) {
                console.error('Upload error', err);
                alert('เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ');
            }
        });
    }

    // Handle video URL updates
    if (propVideoUrl) {
        propVideoUrl.addEventListener('input', (ev) => {
            const fid = propId.value;
            const found = findElementRecursiveWithParent(fid);
            if (!found || !found.el) return;
            found.el.videoUrl = propVideoUrl.value.trim();
            const emb = toYouTubeEmbed(found.el.videoUrl || '');
            propVideoPreview.innerHTML = emb ?
                `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>` :
                `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            render();
            if (typeof updatePreviewAndJson === 'function') updatePreviewAndJson();
        });
    }

    deleteBtn.addEventListener('click', () => deleteElement(selectedId));

    // Search / Filter
    const toolSearch = document.getElementById('toolSearch');
    const propSearch = document.getElementById('propSearch');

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
