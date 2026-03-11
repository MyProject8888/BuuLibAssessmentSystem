{{--
/**
 * ===========================================================================================
 * ไฟล์: preview-logic.blade.php
 * ===========================================================================================
 * คืออะไร: สคริปต์แสดงตัวอย่างแบบสอบถามใน modal preview
 *
 * ทำไมต้องมี: ให้ผู้สร้างเห็นว่าแบบสอบถามจะแสดงผลอย่างไรก่อนเผยแพร่
 *            รองรับหลายหน้า (multi-page) และ Skip Logic
 *
 * มาจากไหน: ถูกเรียกใช้ (include) ใน Create-survey.blade.php
 *            ทำงานร่วมกับ preview-modal.blade.php (UI)
 *
 * ฟังก์ชันหลัก:
 *    - getPreviewPages(): ดึงรายการหน้าจาก state
 *    - renderPreviewPage(): วาด element ของหน้าปัจจุบัน
 *    - renderEl(el, prefix): สร้าง HTML สำหรับ element
 *    - attachPreviewEventListeners(): ผูก event สำหรับ ranking
 *
 * การนำทาง:
 *    - previewNextBtn: ไปหน้าถัดไป (รองรับ Skip Logic)
 *    - previewPrevBtn: กลับหน้าก่อนหน้า (ใช้ history)
 *    - previewSubmitBtn: จำลองการส่งแบบสอบถาม
 *
 * Skip Logic:
 *    - เมื่อกดถัดไป จะเรียก evaluatePageSkipLogic()
 *    - ถ้าตรงเงื่อนไข จะข้ามไปหน้าที่กำหนด
 */
--}}
<script>
    /*
     * ===========================================================================================
     * ส่วนที่ 1: ตัวแปรและฟังก์ชันช่วย
     * ===========================================================================================
     */
    const previewModal = document.getElementById('previewModal');
    const previewPrevBtn = document.getElementById('previewPrevBtn');
    const previewNextBtn = document.getElementById('previewNextBtn');
    const previewSubmitBtn = document.getElementById('previewSubmitBtn');

    let previewPages = [];
    let previewAnswers = {};

    /**
     * initPreviewPages - Clone state เพื่อบ้องกันการแก้ไขกระทบหน้าหลัก (Deep Copy)
     */
    function initPreviewPages() {
        let source = [];
        if (state.pages && state.pages.length) {
            source = state.pages;
        } else {
            // กรณีไม่มี pages (single page mode)
            source = [{
                name: (document.getElementById('surveyTitle') && document.getElementById('surveyTitle').value) || 'page1',
                elements: state.elements || []
            }];
        }

        // Deep clone เพื่อแยก memory reference
        try {
            previewPages = JSON.parse(JSON.stringify(source)); // ป้องกันการแก้ไข preview ไปกระทบ state หลัก
        } catch (e) {
            console.error('Error cloning preview state:', e);
            previewPages = [];
        }

        // Normalize fields
        previewPages.forEach((p, idx) => {
            // map title -> name
            p.name = p.title || p.name || ('Page ' + (idx + 1));
            if (!p.elements) p.elements = [];
        });
    }

    /**
     * getPreviewPages - ดึงรายการหน้าจาก local preview state (previewPages)
     * คืนค่า: array ของ { name, elements }
     */
    function getPreviewPages() {
        return previewPages;
    }

    function savePreviewAnswers() {
        const form = document.getElementById('previewForm');
        if (!form) return;
        const fd = new FormData(form);

        const checkboxGroups = new Set();
        form.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            const name = cb.name.replace('[]', '');
            checkboxGroups.add(name);
        });
        checkboxGroups.forEach(name => {
            previewAnswers[name] = [];
        });

        for (let [key, value] of fd.entries()) {
            if (key.endsWith('[]')) {
                const cleanKey = key.replace('[]', '');
                if (!Array.isArray(previewAnswers[cleanKey])) previewAnswers[cleanKey] = [];
                if (!previewAnswers[cleanKey].includes(value)) {
                    previewAnswers[cleanKey].push(value);
                }
            } else {
                if (value && typeof value === 'object' && 'name' in value) {
                    previewAnswers[key] = value.name || '';
                } else {
                    previewAnswers[key] = value;
                }
            }
        }
    }

    function restorePreviewAnswers() {
        const form = document.getElementById('previewForm');
        if (!form) return;
        for (const [key, value] of Object.entries(previewAnswers)) {
            if (value === undefined || value === null || value === '') continue;

            const textInput = form.querySelector(`input[type="text"][name="${key}"], textarea[name="${key}"]`);
            if (textInput) {
                textInput.value = value;
                continue;
            }

            const radioInputs = form.querySelectorAll(`input[type="radio"][name="${key}"]`);
            if (radioInputs.length > 0) {
                radioInputs.forEach(radio => {
                    radio.checked = (radio.value === String(value));
                });
                continue;
            }

            const checkboxInputs = form.querySelectorAll(`input[type="checkbox"][name="${key}[]"]`);
            if (checkboxInputs.length > 0 && Array.isArray(value)) {
                checkboxInputs.forEach(checkbox => {
                    checkbox.checked = value.includes(checkbox.value);
                });
                continue;
            }

            const selectInput = form.querySelector(`select[name="${key}"], select[name="${key}[]"]`);
            if (selectInput) {
                if (selectInput.multiple && Array.isArray(value)) {
                    Array.from(selectInput.options).forEach(option => {
                        option.selected = value.includes(option.value);
                    });
                } else {
                    selectInput.value = value;
                }
                continue;
            }

            const rangeInput = form.querySelector(`input[type="range"][name="${key}"]`);
            if (rangeInput) {
                rangeInput.value = value;
                continue;
            }
            
            const fileNameEl = document.getElementById(`filename-${key}`);
            if (fileNameEl) {
                fileNameEl.textContent = value;
                fileNameEl.classList.add('text-green-600', 'font-medium');
                continue;
            }
        }
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 2: ตัวแปรสถานะการนำทาง
     * ===========================================================================================
     */
    let previewIndex = 0;     // ตำแหน่งหน้าปัจจุบัน (0-based)
    let pageHistory = [];      // เก็บ history หน้าที่เคยไป เพื่อให้ปุ่ม "ก่อนหน้า" กลับไปหน้าที่มาจริงๆ

    function renderPreviewPage() {
        const pages = getPreviewPages();
        const page = pages[previewIndex] || {
            elements: []
        };
        document.getElementById('previewTitle').textContent = document.getElementById('surveyTitle').value;
        document.getElementById('previewDesc').textContent = document.getElementById('surveyDesc').value;
        try {
            const t = typeof window.getCurrentTheme === 'function' ? window.getCurrentTheme() : {};
            const img = document.getElementById('previewHeadImage');
            if (img) {
                const u = (t && t.headImageUrl) ? String(t.headImageUrl).trim() : '';
                if (u) {
                    img.src = u;
                    img.style.display = '';
                } else {
                    img.src = '';
                    img.style.display = 'none';
                }
            }
        } catch (e) {}
        const form = document.getElementById('previewForm');
        form.innerHTML = '';

        const ph = document.createElement('div');
        ph.className = 'mb-4';
        ph.innerHTML =
            `<h3 class="font-semibold text-gray-700 mb-2">${page.name || 'หน้าที่ ' + (previewIndex+1)}</h3>`;
        form.appendChild(ph);

        /*
         * renderEl - สร้าง HTML สำหรับ element เดี่ยว
         * คืออะไร: สร้าง div ที่มี input ตาม type
         * พารามิเตอร์:
         *    - el: object ของ element
         *    - prefix: หมายเลขแสดง เช่น "1", "1.1"
         * คืนค่า: div element ที่พร้อมใส่ใน form
         *
         * รองรับ types:
         *    - text, textarea: ช่องพิมพ์
         *    - select, multiselect, radio, checkbox: ตัวเลือก
         *    - rating: คะแนน (peer-checked)
         *    - slider: แถบเลื่อน (input range)
         *    - boolean: ใช่/ไม่ใช่
         *    - file: อัปโหลดไฟล์
         *    - image: แสดงรูปภาพ (เลือกหรือแสดงอย่างเดียว)
         *    - video: YouTube embed
         *    - ranking: ลากจัดลำดับ
         *    - paneldynamic: ชุดคำถามซ้ำ (recursive)
         * 
         * @param el - element ที่จะ render
         * @param prefix - หมายเลขลำดับที่จะแสดง
         * @param panelContext - (optional) { panelId, instanceIndex } สำหรับ child elements ใน panel
         */
        // Helper: build input name (composite for panel children) and recursive traversal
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
                        const count = parseInt(el.panelCount || 1, 10) || 1;
                        for (let i = 0; i < count; i++) {
                            forEachElementRecursive(el.templateElements, cb, el, { panelId: el.id || el.name, instanceIndex: i });
                        }
                    }
                    // support nested pages/elements if present
                    if (el.elements && Array.isArray(el.elements)) {
                        forEachElementRecursive(el.elements, cb, el, panelContext);
                    }
                });
            }
        }

        function renderEl(el, prefix, panelContext = null) {
            const div = document.createElement('div');
            div.className = 'space-y-3 mb-4';
            
            // สร้าง input name: ถ้าอยู่ใน panel ให้ใช้ composite ID
            const inputName = panelContext 
                ? `${panelContext.panelId}_${panelContext.instanceIndex}_${el.id || el.name}`
                : (el.id || el.name);

            if (el.type === 'heading' || el.isHeading) {
                const title = el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>';
                const desc = el.placeholder ? `<p class="text-sm text-gray-500 break-words whitespace-pre-line [overflow-wrap:anywhere]">${formatMultiline(el.placeholder)}</p>` : '';
                div.innerHTML =
                    `<div class="space-y-1">
                        <h3 class="text-xl font-semibold text-gray-800 break-words whitespace-normal [overflow-wrap:anywhere]">${title}</h3>
                        ${desc}
                    </div>`;
                return div;
            }
            
            if (el.type === 'textblock') {
                div.innerHTML = `<div class="text-gray-700 leading-relaxed break-words whitespace-pre-line [overflow-wrap:anywhere]">${el.label ? formatMultiline(el.label) : '<span class="text-gray-400 italic">ข้อความ</span>'}</div>`;
                return div;
            }

            // Conditions to treat as display-only (no numbering)
            const isDisplay = el.displayOnly || 
                              el.type === 'image_display' || 
                              el.type === 'textblock' ||
                              el.type === 'video' || 
                              el.type === 'html' || 
                              (el.type === 'image' && (!el.options || !el.options.length));

            const badgeHtml = isDisplay ? '' :
                `<span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500">${prefix}</span>`;
            div.innerHTML = `
              <div class="flex items-start gap-3">
                ${badgeHtml}
                <div class="flex-1">
                  <label class="block text-base font-semibold text-gray-800">${el.label || el.name || '<span class="text-gray-400 italic">หัวข้อคำถาม</span>'} ${el.required ? '<span class="text-red-500">*</span>' : ''}</label>
                  ${el.placeholder ? `<p class="text-sm text-gray-500 mb-2 whitespace-pre-line">${formatMultiline(el.placeholder)}</p>` : ''}
                </div>
              </div>
            `;

            // primitive controls
            if (el.type === 'text') {
                div.innerHTML +=
                    `<input type="text" name="${inputName}" class="form-control" placeholder="คำตอบของคุณ...">`;
            } else if (el.type === 'textarea') {
                div.innerHTML +=
                    `<textarea name="${inputName}" class="form-control" rows="3" placeholder="คำตอบของคุณ..."></textarea>`;
            } else if (el.type === 'select') {
                const opts = (el.options || el.choices || []).map(o => `<option value="${o}">${o}</option>`).join('');
                div.innerHTML +=
                    `<select name="${inputName}" class="form-control"><option value="">กรุณาเลือก...</option>${opts}</select>`;
            } else if (el.type === 'multiselect') {
                // render a multi-select with multiple attribute
                const mopts = (el.options || el.choices || []).map(o => `<option>${o}</option>`).join('');
                div.innerHTML +=
                    `<select name="${inputName}[]" multiple class="form-control">${mopts}</select>`;
            } else if (el.type === 'radio') {
                div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="${inputName}" value="${opt}" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                        <span class="text-gray-700">${opt}</span>
                    </label>
                `).join('') + `</div>`;
            } else if (el.type === 'checkbox') {
                div.innerHTML += `<div class="space-y-2">` + (el.options || el.choices || []).map(opt => `
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="${inputName}[]" value="${opt}" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-gray-700">${opt}</span>
                    </label>
                `).join('') + `</div>`;
            } else if (el.type === 'rating') {
                let stars = '';
                const start = el.start || 1;
                const max = el.max || (start + 4);
                for (let i = start; i <= max; i++) {
                    stars += `<label class="cursor-pointer inline-flex items-center justify-center px-1">
                        <input type="radio" name="${inputName}" value="${i}" class="sr-only peer">
                        <div class="w-12 h-12 rounded-full border-2 border-gray-200 flex items-center justify-center text-lg font-medium text-gray-600 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-600 hover:border-blue-400 transition">
                            ${i}
                        </div>
                    </label>`;
                }
                div.innerHTML += `<div class="flex items-center justify-center gap-3">${stars}</div>`;
            } else if (el.type === 'video') {
                const emb = toYouTubeEmbed(el.videoUrl || '');
                if (emb) div.innerHTML +=
                    `<div class="aspect-video rounded overflow-hidden border"><iframe src="${emb}" frameborder="0" allowfullscreen class="w-full h-full"></iframe></div>`;
                else div.innerHTML +=
                    `<div class="aspect-video bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400">วางลิงก์ YouTube เพื่อดูตัวอย่าง</div>`;
            } else if (el.type === 'slider') {
                div.innerHTML += `<div class="px-2 py-4">
                    <input type="range" name="${inputName}" min="${el.min||0}" max="${el.max||100}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    <div class="flex justify-between text-sm text-gray-500 mt-2"><span>${el.min||0}</span><span>${el.max||100}</span></div>
                </div>`;
            } else if (el.type === 'boolean') {
                div.innerHTML += `<div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${inputName}" value="true" class="w-5 h-5 text-blue-600"> <span>${el.trueLabel || 'ใช่'}</span></label>
                    <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="${inputName}" value="false" class="w-5 h-5 text-blue-600"> <span>${el.falseLabel || 'ไม่ใช่'}</span></label>
                </div>`;
            } else if (el.type === 'file') {
                div.innerHTML +=
                    `<div class="space-y-1">
                        <input type="file" name="${inputName}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                        <div id="filename-${inputName}" class="text-xs text-gray-400"></div>
                    </div>`;
            } else if (el.type === 'image' || el.type === 'image_display') {
                const isDisplayOnly = el.displayOnly || el.type === 'image_display';
                
                // Width and Height styles
                const wStyle = el.imageWidth ? `width:${el.imageWidth}px;` : '';
                const hStyle = el.imageHeight ? `height:${el.imageHeight}px;` : '';
                const containerStyle = wStyle + hStyle;
                
                // Grid columns - use imageCols if set, otherwise default
                let gridColsClass = 'grid-cols-2 md:grid-cols-3';
                if (el.imageCols) {
                    gridColsClass = `grid-cols-${el.imageCols}`;
                }
                
                // Aspect ratio: use only if no width AND no height specified
                const aspectClass = (!el.imageWidth && !el.imageHeight) ? 'aspect-video' : '';
                
                // Image dimensions: use h-full only if container has height, otherwise use h-auto
                const imgHeightClass = el.imageHeight ? 'h-full' : 'h-auto';
                
                const fitClass = el.imageFit ? `object-${el.imageFit}` : 'object-cover';

                if (isDisplayOnly) {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                            <div class="block">
                              <div class="${aspectClass} rounded border overflow-hidden" style="${containerStyle}">
                                <img src="${src}" alt="${el.alt||''}" class="w-full ${imgHeightClass} ${fitClass}" />
                              </div>
                            </div>
                          `).join('');
                        div.innerHTML += `<div class="grid ${gridColsClass} gap-3">${imgs}</div>`;
                        if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        div.innerHTML +=
                            `<div class="grid ${gridColsClass} gap-4"><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                } else {
                    if (el.options && el.options.length) {
                        let imgs = el.options.map((src, i) => `
                            <label class="cursor-pointer block">
                              <input type="radio" name="${inputName}" value="${i}" class="sr-only peer">
                              <div class="${aspectClass} rounded border overflow-hidden peer-checked:ring-2 peer-checked:ring-blue-600 peer-checked:border-transparent relative" style="${containerStyle}">
                                <img src="${src}" alt="${el.alt||''}" class="w-full ${imgHeightClass} ${fitClass}" />
                                <div class="absolute inset-0 bg-blue-500/10 hidden peer-checked:block"></div>
                              </div>
                            </label>
                          `).join('');
                        div.innerHTML += `<div class="grid ${gridColsClass} gap-3">${imgs}</div>`;
                        if (el.caption) div.innerHTML += `<div class="text-sm text-gray-500 mt-2">${el.caption}</div>`;
                    } else {
                        div.innerHTML +=
                            `<div class="grid ${gridColsClass} gap-4"><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div><div class="${aspectClass} bg-gray-100 rounded border border-gray-200 flex items-center justify-center text-gray-400" style="${containerStyle}"><i data-lucide="image" class="w-6 h-6"></i></div></div>`;
                    }
                }
            } else if (el.type === 'ranking') {
                // add id and ranking-item class to support drag/drop in modal preview
                div.innerHTML += `<div id="ranking-${inputName}" class="space-y-2 border border-gray-200 rounded p-4 bg-gray-50">` + (el
                    .options || []).map((opt, i) => `
                    <div class="ranking-item flex items-center gap-3 p-3 bg-white border border-gray-200 rounded shadow-sm" draggable="true">
                        <span class="text-gray-400 font-bold w-6 text-center">${i+1}</span>
                        <span class="text-gray-700">${opt}</span>
                    </div>
                `).join('') + `</div>`;
            } else if (el.type === 'paneldynamic') {
                // Render panel instances and recurse into templateElements
                const count = parseInt(el.panelCount || 1, 10) || 1;
                const allowAdd = el.allowAdd !== false; // default true
                const allowRemove = el.allowRemove !== false; // default true
                const addRowText = el.addRowText || 'เพิ่มชุดคำถาม';
                
                const panelContainer = document.createElement('div');
                panelContainer.className = 'paneldynamic-preview-container space-y-3';
                panelContainer.dataset.panelId = el.id || el.name;
                panelContainer.dataset.panelCount = count;
                
                for (let p = 0; p < count; p++) {
                    const instWrap = document.createElement('div');
                    instWrap.className = 'panel-instance p-4 bg-white border rounded-lg shadow-sm';
                    instWrap.dataset.instanceIndex = p;
                    
                    // Header with title and remove button
                    const header = document.createElement('div');
                    header.className = 'flex justify-between items-center mb-3';
                    
                    const title = document.createElement('div');
                    title.className = 'font-semibold text-gray-700';
                    title.textContent = `${el.label || el.name || 'Panel'} ${p+1}`;
                    header.appendChild(title);
                    
                    // Remove button (only if allowRemove and more than 1 instance)
                    if (allowRemove && count > 1) {
                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'text-red-500 hover:text-red-700 text-sm flex items-center gap-1';
                        removeBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg><span>ลบชุดนี้</span>`;
                        removeBtn.onclick = () => removePreviewPanelInstance(el.id || el.name, p);
                        header.appendChild(removeBtn);
                    }
                    
                    instWrap.appendChild(header);
                    
                    // render children with composite numbering prefix and panel context for unique input names
                    let visibleChildIndex = 0;
                    (el.templateElements || []).forEach((child, cidx) => {
                         const isChildDisplay = child.displayOnly || 
                              child.type === 'image_display' || 
                              child.type === 'video' || 
                              child.type === 'html' || 
                              (child.type === 'image' && (!child.options || !child.options.length)) ||
                              child.isHeading;
                        
                        let childIndex = 0;
                        if (!isChildDisplay) {
                            visibleChildIndex++;
                            childIndex = visibleChildIndex;
                        }

                        // const childIndex = (el.templateElements || []).slice(0, cidx + 1 || []).filter(x => !x
                        //    .isHeading && !x.displayOnly).length;
                        
                        const childPrefix = `${prefix}.${childIndex}`;
                        // ส่ง panelContext ให้ child ใช้สร้าง composite input name
                        const childNode = renderEl(child, childPrefix, { panelId: el.id || el.name, instanceIndex: p });
                        instWrap.appendChild(childNode);
                    });
                    panelContainer.appendChild(instWrap);
                }
                
                // Add button
                if (allowAdd) {
                    const addBtn = document.createElement('button');
                    addBtn.type = 'button';
                    addBtn.className = 'add-panel-preview-btn w-full py-3 border-2 border-dashed border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-400 transition-colors flex items-center justify-center gap-2';
                    addBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v8"/><path d="M8 12h8"/></svg><span>${addRowText}</span>`;
                    addBtn.onclick = () => addPreviewPanelInstance(el.id || el.name);
                    panelContainer.appendChild(addBtn);
                }
                
                div.appendChild(panelContainer);
            }

            return div;
        }

        // render top-level elements (skip headings and display-only elements when counting)
        let visiblePageIndex = 0;
        page.elements.forEach((el, idx) => {
             const isDisplay = el.displayOnly || 
                              el.type === 'image_display' || 
                              el.type === 'textblock' ||
                              el.type === 'video' || 
                              el.type === 'html' || 
                              (el.type === 'image' && (!el.options || !el.options.length)) ||
                              el.isHeading;
            
            let displayIndex = 0;
            if (!isDisplay) {
                visiblePageIndex++;
                displayIndex = visiblePageIndex;
            }

            // const displayIndex = (page.elements.slice(0, idx + 1) || []).filter(x => !x.isHeading && !x
            //    .displayOnly).length;
            const node = renderEl(el, displayIndex);
            form.appendChild(node);
        });

        // Update navigation buttons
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
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
        // attach handlers for interactive components in modal preview (ranking drag/drop, etc.)
        if (typeof attachPreviewEventListeners === 'function') attachPreviewEventListeners();
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 4: Ranking Drag/Drop - ลากจัดลำดับใน preview
     * ===========================================================================================
     * คืออะไร: ให้ผู้สร้างทดสอบลากจัดลำดับใน modal preview
     * ทำไม: ranking ต้องทดสอบการทำงานจริง
     */
    let _previewDraggedItem = null;  // เก็บ item ที่กำลังลาก

    function attachPreviewEventListeners() {
        document.querySelectorAll('[id^="previewForm"], #previewForm').forEach(() => {});
        // attach to any ranking containers inside previewForm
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

    function previewHandleDragStart(e) {
        _previewDraggedItem = this;
        this.classList.add('dragging');
        try { e.dataTransfer.effectAllowed = 'move'; } catch (err) {}
    }

    function previewHandleDragOver(e) {
        e.preventDefault();
    }

    function previewHandleDrop(e) {
        e.preventDefault();
        if (!_previewDraggedItem || _previewDraggedItem === this) return;
        const parent = this.parentNode;
        const draggedIndex = Array.from(parent.children).indexOf(_previewDraggedItem);
        const targetIndex = Array.from(parent.children).indexOf(this);

        if (draggedIndex < targetIndex) parent.insertBefore(_previewDraggedItem, this.nextSibling);
        else parent.insertBefore(_previewDraggedItem, this);
    }

    function previewHandleDragEnd(e) {
        if (this) this.classList.remove('dragging');
        _previewDraggedItem = null;
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 4.1: ฟังก์ชันเพิ่ม/ลบชุดคำถาม Panel Dynamic ใน Preview
     * ===========================================================================================
     */
    function addPreviewPanelInstance(panelId) {
        savePreviewAnswers();
        // หา element ใน state
        const pages = getPreviewPages();
        const page = pages[previewIndex];
        if (!page) return;
        
        // ค้นหา element แบบ recursive (รองรับ nested panels)
        let el = null;
        if (typeof findElementRecursive === 'function') {
            el = findElementRecursive(panelId, page.elements);
        } else {
            // Fallback manual recursive search
             const findRec = (id, list) => {
                for (let e of list) {
                    if (e.id === id || e.name === id) return e;
                    if (e.templateElements && Array.isArray(e.templateElements)) {
                        const f = findRec(id, e.templateElements);
                        if (f) return f;
                    }
                }
                return null;
             };
             el = findRec(panelId, page.elements);
        }
        
        if (!el || el.type !== 'paneldynamic') return;
        
        // เพิ่ม panelCount
        el.panelCount = (parseInt(el.panelCount) || 1) + 1;
        
        // render ใหม่
        renderPreviewPage();
        restorePreviewAnswers();
    }
    
    function removePreviewPanelInstance(panelId, instanceIndex) {
        savePreviewAnswers();
        // หา element ใน state
        const pages = getPreviewPages();
        const page = pages[previewIndex];
        if (!page) return;
        
        // ค้นหา element แบบ recursive (รองรับ nested panels)
        let el = null;
        if (typeof findElementRecursive === 'function') {
            el = findElementRecursive(panelId, page.elements);
        } else {
             // Fallback manual recursive search
             const findRec = (id, list) => {
                for (let e of list) {
                    if (e.id === id || e.name === id) return e;
                    if (e.templateElements && Array.isArray(e.templateElements)) {
                        const f = findRec(id, e.templateElements);
                        if (f) return f;
                    }
                }
                return null;
             };
             el = findRec(panelId, page.elements);
        }
        
        if (!el || el.type !== 'paneldynamic') return;
        
        // ลด panelCount (minimum 1)
        const currentCount = parseInt(el.panelCount) || 1;
        if (currentCount > 1) {
            el.panelCount = currentCount - 1;
            renderPreviewPage();
            restorePreviewAnswers();
        }
    }

    /*
     * ===========================================================================================
     * ส่วนที่ 5: Event Listeners - ปุ่มนำทางและปิด
     * ===========================================================================================
     */

    // ปุ่มเปิด Preview Modal
    document.getElementById('previewBtn').addEventListener('click', () => {
        initPreviewPages();     // Clone state ก่อนเริ่ม Preview
        previewIndex = 0;       // เริ่มที่หน้าแรก
        pageHistory = [];       // Reset history
        previewModal.classList.remove('hidden');
        previewModal.classList.add('flex');
        renderPreviewPage();
    });

    // ปุ่มก่อนหน้า - ใช้ history เพื่อกลับไปหน้าที่มาจริงๆ
    if (previewPrevBtn) previewPrevBtn.addEventListener('click', () => {
        // ใช้ history เพื่อกลับไปหน้าที่มาจริงๆ
        if (pageHistory.length > 0) {
            previewIndex = pageHistory.pop();  // ดึงหน้าก่อนหน้าออกจาก history
            console.log('Going back to page from history:', previewIndex);
            renderPreviewPage();
        }
    });

    /*
     * ปุ่มถัดไป - รองรับ Skip Logic
     * การทำงาน:
     *    1. เรียก evaluatePageSkipLogic() เพื่อตรวจสอบเงื่อนไข
     *    2. ถ้าตรงเงื่อนไข: ข้ามไปหน้าที่กำหนด
     *    3. ถ้าไม่ตรง: ไปหน้าถัดไป
     */
    if (previewNextBtn) previewNextBtn.addEventListener('click', () => {
        const pages = getPreviewPages();
        const currentPageBeforeMove = previewIndex; // เก็บหน้าปัจจุบันก่อนย้าย
        
        // Check skip logic (if function exists from skip-logic.blade.php)
        if (typeof evaluatePageSkipLogic === 'function') {
            const skipResult = evaluatePageSkipLogic();
            console.log('Skip logic result:', skipResult);
            
            if (skipResult === '__submit__') {
                alert('Skip Logic: ข้ามไปส่งแบบฟอร์ม');
                previewModal.classList.add('hidden');
                previewModal.classList.remove('flex');
                return;
            }
            
            if (typeof skipResult === 'number' && skipResult >= 0) {
                console.log('Jumping to page index:', skipResult);
                pageHistory.push(currentPageBeforeMove); // บันทึก history
                previewIndex = skipResult;
                renderPreviewPage();
                return;
            }
        }
        
        // Default: go to next page
        if (previewIndex < pages.length - 1) {
            pageHistory.push(currentPageBeforeMove); // บันทึก history
            previewIndex += 1;
            renderPreviewPage();
        }
    });

    if (previewSubmitBtn) previewSubmitBtn.addEventListener('click', () => {
        alert('ตัวอย่าง: เมื่อส่งจริง จะส่งข้อมูลผู้ตอบ');
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    });

    document.getElementById('closePreview').addEventListener('click', () => {
        previewModal.classList.add('hidden');
        previewModal.classList.remove('flex');
    });
</script>
