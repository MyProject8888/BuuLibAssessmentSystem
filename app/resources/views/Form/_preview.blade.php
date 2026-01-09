<div class="Form" >
    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="bg-white shadow-sm border border-gray-200 rounded-lg overflow-hidden survey-shell">
            <!-- Blue top bar -->
            <div class="h-2 bg-blue-600 w-full"></div>
            
            <!-- Form content -->
            <div class="p-8">
                <!-- Survey Title and Description -->
                <h1 id="surveyTitle" class="text-2xl font-bold text-gray-900 mb-2">ชื่อแบบสำรวจ</h1>
                <p id="surveyDesc" class="text-gray-500 mb-8 pb-6 border-b border-gray-100">คำอธิบาย</p>
                
                <!-- Form Questions -->
                <form id="surveyForm" class="space-y-8">
                    <!-- Questions will be dynamically rendered here -->
                </form>
            </div>
            
            <!-- Footer with navigation -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 flex justify-between items-center">
                <span class="text-xs text-gray-400">Powered by BUU Library</span>
                <div class="flex items-center gap-2">
                    <button id="prevBtn" type="button"
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded hover:bg-gray-50 text-sm hidden">
                        ก่อนหน้า
                    </button>
                    <button id="nextBtn" type="button"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium text-sm hidden">
                        ถัดไป
                    </button>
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
    lucide.createIcons();
    
    // Survey data: use server-provided `$survey` if available, otherwise fall back to a sample
    let surveyData = {!! isset($survey) ? json_encode($survey, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : 'null' !!};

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
    
    let currentPageIndex = 0;
    let formAnswers = {};
    let pageHistory = []; // เก็บ history สำหรับปุ่มก่อนหน้า เมื่อใช้ skip logic
    
    // Initialize form
    function initForm() {
        document.getElementById('surveyTitle').textContent = surveyData.title;
        document.getElementById('surveyDesc').textContent = surveyData.description;
        formAnswers = {}; // รีเซ็ตคำตอบ
        renderPage(currentPageIndex);
    }
    
    /**
     * บันทึกคำตอบจากหน้าปัจจุบันลงใน formAnswers
     */
    function saveCurrentPageAnswers() {
        const form = document.getElementById('surveyForm');
        if (!form) return;
        
        const formData = new FormData(form);
        
        for (let [key, value] of formData.entries()) {
            if (key.endsWith('[]')) {
                const cleanKey = key.replace('[]', '');
                if (!formAnswers[cleanKey]) formAnswers[cleanKey] = [];
                // เช็กว่าค่านี้ยังไม่มีใน array
                if (!formAnswers[cleanKey].includes(value)) {
                    formAnswers[cleanKey].push(value);
                }
            } else {
                formAnswers[key] = value;
            }
        }
        
        console.log('Saved answers so far:', formAnswers);
    }
    
    // Render a specific page
    function renderPage(pageIndex) {
        const surveyForm = document.getElementById('surveyForm');
        const page = surveyData.pages[pageIndex];
        
        if (!page) return;
        
        surveyForm.innerHTML = '';
        
        // Render each element
        page.elements.forEach((element, index) => {
            const questionDiv = document.createElement('div');
            questionDiv.className = 'space-y-3';
            questionDiv.innerHTML = renderElement(element, index + 1);
            surveyForm.appendChild(questionDiv);
        });
        
        // Update navigation buttons
        updateNavigationButtons();
        
        // Re-initialize icons
        lucide.createIcons();
        
        // Attach event listeners
        attachEventListeners();
    }
    
    // Render individual element
    function renderElement(el, displayNum) {
        let html = '';
        
        // Skip display-only elements
        if (el.displayOnly) {
            if (el.type === 'video') {
                const embedUrl = toYouTubeEmbed(el.videoUrl);
                if (embedUrl) {
                    html += `<div class="aspect-video rounded overflow-hidden border">
                        <iframe src="${embedUrl}" frameborder="0" allowfullscreen class="w-full h-full"></iframe>
                    </div>`;
                }
            } else if (el.type === 'image' && el.options && el.options.length) {
                html += `<div class="space-y-2">`;
                el.options.forEach(src => {
                    html += `<img src="${src}" alt="" class="w-full rounded border">`;
                });
                html += `</div>`;
            }
            return html;
        }
        
        // Question label
        html += `<div class="flex items-baseline gap-2 mb-3">
            <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-xs font-bold text-gray-500 flex-shrink-0">${displayNum}</span>
            <label class="text-gray-900 font-medium">${el.label}${el.required ? '<span class="required-asterisk">*</span>' : ''}</label>
        </div>`;
        
        // Placeholder/description
        if (el.placeholder) {
            html += `<p class="text-sm text-gray-500 mb-3 ml-8">${el.placeholder}</p>`;
        }
        
        // Render input based on type
        html += `<div class="ml-8">`;
        
        switch(el.type) {
            case 'text':
                html += `<input type="text" name="${el.id}" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''}>`;
                break;
                
            case 'textarea':
                html += `<textarea name="${el.id}" rows="4" class="form-control" placeholder="${el.placeholder || 'คำตอบของคุณ...'}" ${el.required ? 'required' : ''}></textarea>`;
                break;
                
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
                html += `<select name="${el.id}" class="form-control" ${el.required ? 'required' : ''}>
                    <option value="">กรุณาเลือก...</option>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
                
            case 'multiselect':
                html += `<select name="${el.id}[]" class="form-control" multiple ${el.required ? 'required' : ''}>`;
                (el.options || []).forEach(opt => {
                    html += `<option value="${opt}">${opt}</option>`;
                });
                html += `</select>`;
                break;
                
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
                
            case 'file':
                html += `<div class="file-upload-area" onclick="document.getElementById('file-${el.id}').click()">
                    <i data-lucide="upload-cloud" class="w-8 h-8 mx-auto mb-2 text-gray-400"></i>
                    <p class="text-gray-500">คลิกเพื่ออัปโหลดไฟล์</p>
                    <input type="file" id="file-${el.id}" name="${el.id}" class="hidden" ${el.required ? 'required' : ''}>
                </div>`;
                break;
                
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
                
            case 'paneldynamic':
                // Render panel instances
                const panelCount = el.panelCount || 1;
                for (let pi = 0; pi < panelCount; pi++) {
                    html += `<div class="p-4 bg-gray-50 rounded border border-gray-200 mb-4">
                        <div class="text-sm text-gray-600 font-medium mb-4">ชุดที่ ${pi + 1}</div>
                        <div class="space-y-4">`;
                    
                    (el.templateElements || []).forEach((child, ci) => {
                            if (!child.displayOnly) {
                                const childId = `${el.id}_${pi}_${child.id}`;
                                // pass the parent's display number so children are numbered like "4.1", "4.2"
                                html += renderPanelElement(child, childId, displayNum, ci + 1);
                        }
                    });
                    
                    html += `</div></div>`;
                }
                break;
        }
        
        html += `</div>`;
        
        return html;
    }
    
    // Render element inside panel by delegating to renderElement so markup, badge and spacing match exactly
    function renderPanelElement(el, id, panelNum, childNum) {
        const copy = Object.assign({}, el);
        copy.id = id; // ensure unique input `name`
        const displayNum = `${panelNum}.${childNum}`;
        return renderElement(copy, displayNum);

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
    
    // Event handlers
    function selectRadio(name, index) {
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
        const square = document.querySelector(`[data-checkbox="${name}-${index}"]`);
        const input = document.querySelectorAll(`input[name="${name}[]"]`)[index];
        
        if (square && input) {
            square.classList.toggle('checked');
            input.checked = !input.checked;
        }
    }
    
    function selectRating(name, value) {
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
                item.addEventListener('dragstart', handleDragStart);
                item.addEventListener('dragover', handleDragOver);
                item.addEventListener('drop', handleDrop);
                item.addEventListener('dragend', handleDragEnd);
            });
        });
    }
    
    let draggedItem = null;
    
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
        // Validate current page before proceeding
        const form = document.getElementById('surveyForm');
        if (!form.checkValidity()) {
            form.reportValidity();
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
        
        for (const el of page.elements) {
            if (!el.skipRules || el.skipRules.length === 0) continue;
            
            const answer = answers[el.id] || answers[el.name];
            console.log('Checking skip rules for element:', el.id, 'answer:', answer);
            
            if (answer === undefined || answer === '') continue;
            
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
    
    document.getElementById('submitBtn').addEventListener('click', () => {
        const form = document.getElementById('surveyForm');
        
        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        
        // บันทึกคำตอบหน้าปัจจุบันก่อน
        saveCurrentPageAnswers();
        
        // ใช้ formAnswers ที่เก็บคำตอบจากทุกหน้า
        const allAnswers = { ...formAnswers };
        
        console.log('Form submitted with all answers:', allAnswers);

        // Build payload expected by the controller: array of { question_id, answer }
        const payloadAnswers = Object.keys(allAnswers).map(k => ({ question_id: k, answer: allAnswers[k] }));

        // Get form uuid from server-rendered `formModel` when available
        const formUuid = '{{ isset($formModel) ? ($formModel->Form_uuid) : '' }}';
        if (!formUuid) {
            alert('ไม่พบไอดีแบบสำรวจบนเซิร์ฟเวอร์ — ไม่สามารถส่งข้อมูลได้ (ทดสอบในโหมดตัวอย่าง)');
            return;
        }

        // CSRF token (assumes layout includes <meta name="csrf-token" content="...">)
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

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
                const data = await res.json();
                alert('ขอบคุณสำหรับการตอบแบบสอบถาม!\nID การตอบ: ' + (data.response_id || '-'));
                // Redirect to accept page for this form
                window.location.href = `/Form/${formUuid}/accept`;
            } else if (res.status === 419) {
                alert('SESSION / CSRF หมดอายุ — กรุณารีเฟรชหน้าแล้วลองอีกครั้ง');
            } else if (res.status === 302) {
                alert('ยังไม่ได้ล็อกอิน — ระบบถูกเปลี่ยนเส้นทางไปที่หน้าเข้าสู่ระบบ');
            } else {
                const err = await res.text();
                console.error('Submit failed:', res.status, err);
                alert('เกิดข้อผิดพลาดในการส่งข้อมูล (ดูคอนโซลสำหรับรายละเอียด)');
            }
        })
        .catch(err => {
            console.error('Network error submitting form:', err);
            alert('ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้ (ตรวจสอบคอนโซลและล็อกของเซิร์ฟเวอร์)');
        });
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', () => {
        initForm();
    });
</script>
