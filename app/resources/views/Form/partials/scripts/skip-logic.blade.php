<script>
    /**
     * Skip Logic Module
     * -------------------
     * ควบคุมการข้ามหน้าตามเงื่อนไขที่ผู้สร้างฟอร์มกำหนด
     * 
     * โครงสร้างข้อมูล skipRules ในแต่ละ element:
     * el.skipRules = [
     *   {
     *     id: 'rule_xxx',
     *     condition: {
     *       operator: 'equals' | 'not_equals' | 'contains' | 'greater_than' | 'less_than',
     *       value: 'คำตอบที่เลือก'
     *     },
     *     action: 'jump_to_page',
     *     targetPageId: 'p_xxx'
     *   }
     * ]
     */

    // DOM Elements for Skip Logic UI
    const skipLogicGroup = document.getElementById('skipLogicGroup');
    const propSkipLogicEnabled = document.getElementById('propSkipLogicEnabled');
    const skipLogicSettings = document.getElementById('skipLogicSettings');
    const skipLogicRulesContainer = document.getElementById('skipLogicRules');
    const addSkipRuleBtn = document.getElementById('addSkipRuleBtn');

    // Types that support skip logic (types with selectable options)
    const skipLogicSupportedTypes = ['radio', 'select', 'checkbox', 'boolean', 'rating'];

    /**
     * ตรวจสอบว่า element type รองรับ skip logic หรือไม่
     */
    function supportsSkipLogic(type) {
        return skipLogicSupportedTypes.includes(type);
    }

    /**
     * สร้าง rule ID ใหม่
     */
    function generateRuleId() {
        return 'rule_' + Math.random().toString(36).substr(2, 9);
    }

    /**
     * รับรายชื่อหน้าทั้งหมดเพื่อใช้ใน dropdown
     * ใช้ index แทน id เพราะ id อาจเปลี่ยนได้
     */
    function getPageOptions(excludeCurrentPage = false) {
        const pages = state.pages || [];
        return pages.map((p, idx) => ({
            id: String(idx), // ใช้ index เป็น id
            title: p.title || `หน้าที่ ${idx + 1}`,
            index: idx
        })).filter((p, idx) => !excludeCurrentPage || idx !== currentPageIndex);
    }

    // Helper: consistent input naming for panel children and recursive traversal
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
                if (el.elements && Array.isArray(el.elements)) {
                    forEachElementRecursive(el.elements, cb, el, panelContext);
                }
            });
        }
    }

    /**
     * รับรายชื่อตัวเลือกจาก element (สำหรับ radio, select, checkbox)
     */
    function getElementOptions(el) {
        if (!el) return [];
        
        if (el.type === 'boolean') {
            return [
                { value: 'true', label: el.trueLabel || 'ใช่' },
                { value: 'false', label: el.falseLabel || 'ไม่ใช่' }
            ];
        }
        
        if (el.type === 'rating') {
            const start = el.start || 1;
            const max = el.max || 5;
            const options = [];
            for (let i = start; i <= max; i++) {
                options.push({ value: String(i), label: String(i) });
            }
            return options;
        }
        
        if (el.options && Array.isArray(el.options)) {
            return el.options.map((opt, idx) => ({
                value: opt,
                label: opt
            }));
        }
        
        return [];
    }

    /**
     * Render Skip Logic UI ใน Properties Panel
     */
    function renderSkipLogicUI(el) {
        if (!el || !supportsSkipLogic(el.type)) {
            skipLogicGroup.classList.add('hidden');
            return;
        }
        
        skipLogicGroup.classList.remove('hidden');
        
        // Initialize skipRules array if not exists
        if (!el.skipRules) {
            el.skipRules = [];
        }
        
        // Set checkbox state
        propSkipLogicEnabled.checked = el.skipRules.length > 0;
        
        // Show/hide settings
        if (propSkipLogicEnabled.checked) {
            skipLogicSettings.classList.remove('hidden');
        } else {
            skipLogicSettings.classList.add('hidden');
        }
        
        // Render rules
        renderSkipRules(el);
        
        // Update icons
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
    }

    /**
     * Render รายการ rules ทั้งหมด
     */
    function renderSkipRules(el) {
        if (!skipLogicRulesContainer) return;
        
        skipLogicRulesContainer.innerHTML = '';
        
        if (!el.skipRules || el.skipRules.length === 0) {
            skipLogicRulesContainer.innerHTML = `
                <div class="text-center py-4 text-gray-400 text-xs">
                    <i data-lucide="info" class="w-5 h-5 mx-auto mb-2 opacity-50"></i>
                    <p>ยังไม่มีเงื่อนไข</p>
                </div>
            `;
            if (typeof window.recreateLucide === 'function') window.recreateLucide();
            return;
        }
        
        const elementOptions = getElementOptions(el);
        const pageOptions = getPageOptions(true); // exclude current page
        
        el.skipRules.forEach((rule, ruleIdx) => {
            const ruleDiv = document.createElement('div');
            ruleDiv.className = 'p-3 bg-gray-50 rounded-lg border border-gray-200 space-y-2';
            ruleDiv.dataset.ruleId = rule.id;
            
            // Build options HTML for condition value
            const valueOptionsHtml = elementOptions.map(opt => 
                `<option value="${escapeHtml(opt.value)}" ${rule.condition?.value === opt.value ? 'selected' : ''}>${escapeHtml(opt.label)}</option>`
            ).join('');
            
            // Build pages HTML for target
            const pageOptionsHtml = pageOptions.map(p => 
                `<option value="${p.id}" ${rule.targetPageId === p.id ? 'selected' : ''}>${escapeHtml(p.title)}</option>`
            ).join('');
            
            ruleDiv.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-600">เงื่อนไขที่ ${ruleIdx + 1}</span>
                    <button type="button" class="delete-rule-btn text-red-500 hover:text-red-700 p-1" data-rule-id="${rule.id}">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
                
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 w-12">ถ้าตอบ</span>
                        <select class="rule-value-select flex-1 px-2 py-1 text-xs border border-gray-200 rounded bg-white" data-rule-id="${rule.id}">
                            <option value="">-- เลือกคำตอบ --</option>
                            ${valueOptionsHtml}
                        </select>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500 w-12">ข้ามไป</span>
                        <select class="rule-target-select flex-1 px-2 py-1 text-xs border border-gray-200 rounded bg-white" data-rule-id="${rule.id}">
                            <option value="">-- เลือกหน้า --</option>
                            ${pageOptionsHtml}
                            <option value="__submit__" ${rule.targetPageId === '__submit__' ? 'selected' : ''}>🏁 ส่งแบบฟอร์ม (จบ)</option>
                        </select>
                    </div>
                </div>
            `;
            
            skipLogicRulesContainer.appendChild(ruleDiv);
        });
        
        // Attach event listeners
        attachSkipRuleListeners(el);
        if (typeof window.recreateLucide === 'function') window.recreateLucide();
    }

    /**
     * Escape HTML เพื่อป้องกัน XSS
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * ผูก Event Listeners สำหรับ Skip Logic UI
     */
    function attachSkipRuleListeners(el) {
        // Delete rule buttons
        document.querySelectorAll('.delete-rule-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const ruleId = btn.dataset.ruleId;
                deleteSkipRule(el, ruleId);
            });
        });
        
        // Value select change
        document.querySelectorAll('.rule-value-select').forEach(select => {
            select.addEventListener('change', (e) => {
                const ruleId = select.dataset.ruleId;
                updateSkipRuleValue(el, ruleId, e.target.value);
            });
        });
        
        // Target page select change
        document.querySelectorAll('.rule-target-select').forEach(select => {
            select.addEventListener('change', (e) => {
                const ruleId = select.dataset.ruleId;
                updateSkipRuleTarget(el, ruleId, e.target.value);
            });
        });
    }

    /**
     * เพิ่ม rule ใหม่
     */
    function addSkipRule(el) {
        if (!el) return;
        
        if (!el.skipRules) {
            el.skipRules = [];
        }
        
        const newRule = {
            id: generateRuleId(),
            condition: {
                operator: 'equals',
                value: ''
            },
            action: 'jump_to_page',
            targetPageId: ''
        };
        
        el.skipRules.push(newRule);
        renderSkipRules(el);
        render(); // Update canvas preview
    }

    /**
     * ลบ rule
     */
    function deleteSkipRule(el, ruleId) {
        if (!el || !el.skipRules) return;
        
        el.skipRules = el.skipRules.filter(r => r.id !== ruleId);
        
        // If no rules left, uncheck the enabled checkbox
        if (el.skipRules.length === 0) {
            propSkipLogicEnabled.checked = false;
            skipLogicSettings.classList.add('hidden');
        }
        
        renderSkipRules(el);
        render();
    }

    /**
     * อัพเดตค่าเงื่อนไขของ rule
     */
    function updateSkipRuleValue(el, ruleId, value) {
        if (!el || !el.skipRules) return;
        
        const rule = el.skipRules.find(r => r.id === ruleId);
        if (rule) {
            rule.condition = rule.condition || { operator: 'equals' };
            rule.condition.value = value;
            render();
        }
    }

    /**
     * อัพเดตหน้าเป้าหมายของ rule
     */
    function updateSkipRuleTarget(el, ruleId, targetPageId) {
        if (!el || !el.skipRules) return;
        
        const rule = el.skipRules.find(r => r.id === ruleId);
        if (rule) {
            rule.targetPageId = targetPageId;
            render();
        }
    }

    // Event: Toggle skip logic enabled
    if (propSkipLogicEnabled) {
        propSkipLogicEnabled.addEventListener('change', (e) => {
            const found = findElementRecursiveWithParent(selectedId);
            const el = found ? found.el : null;
            
            if (e.target.checked) {
                skipLogicSettings.classList.remove('hidden');
                // Add first rule if none exist
                if (el && (!el.skipRules || el.skipRules.length === 0)) {
                    addSkipRule(el);
                }
            } else {
                skipLogicSettings.classList.add('hidden');
                // Clear all rules when disabled
                if (el) {
                    el.skipRules = [];
                    render();
                }
            }
        });
    }

    // Event: Add new rule button
    if (addSkipRuleBtn) {
        addSkipRuleBtn.addEventListener('click', () => {
            const found = findElementRecursiveWithParent(selectedId);
            const el = found ? found.el : null;
            if (el) {
                addSkipRule(el);
            }
        });
    }

    /**
     * ===== SKIP LOGIC EVALUATOR (สำหรับ Preview และ Runtime) =====
     */

    /**
     * ประเมินเงื่อนไข skip logic สำหรับ element
     * @param {Object} el - element ที่ต้องการตรวจสอบ
     * @param {any} answer - คำตอบที่ผู้ใช้เลือก
     * @returns {string|null} - page ID ที่ต้องข้ามไป หรือ null ถ้าไม่มีเงื่อนไขตรง
     */
    function evaluateSkipLogic(el, answer) {
        console.log('evaluateSkipLogic called with:', { elId: el?.id, skipRules: el?.skipRules, answer });
        
        if (!el || !el.skipRules || el.skipRules.length === 0) {
            console.log('No skip rules found for element');
            return null;
        }
        
        for (const rule of el.skipRules) {
            console.log('Checking rule:', rule);
            if (!rule.condition || !rule.targetPageId) {
                console.log('Rule missing condition or targetPageId');
                continue;
            }
            
            const conditionMet = evaluateCondition(rule.condition, answer, el.type);
            console.log('Condition met:', conditionMet);
            
            if (conditionMet) {
                console.log('Returning targetPageId:', rule.targetPageId);
                return rule.targetPageId;
            }
        }
        
        return null;
    }

    /**
     * ประเมินเงื่อนไขเดี่ยว
     */
    function evaluateCondition(condition, answer, elementType) {
        const operator = condition.operator || 'equals';
        const targetValue = condition.value;
        
        console.log('Evaluating condition:', { operator, targetValue, answer, elementType });
        
        // Normalize answer for comparison
        let normalizedAnswer = answer;
        if (Array.isArray(answer)) {
            // For checkbox type - check if target value is in the array
            if (operator === 'equals') {
                const result = answer.includes(targetValue);
                console.log('Array includes check:', result);
                return result;
            } else if (operator === 'not_equals') {
                return !answer.includes(targetValue);
            }
            normalizedAnswer = answer.join(',');
        }
        
        // Convert to string for comparison (keep original case for exact match)
        const answerStr = String(normalizedAnswer || '').trim();
        const targetStr = String(targetValue || '').trim();
        
        console.log('Comparing:', { answerStr, targetStr });
        
        let result = false;
        switch (operator) {
            case 'equals':
                result = answerStr === targetStr;
                break;
            case 'not_equals':
                result = answerStr !== targetStr;
                break;
            case 'contains':
                result = answerStr.toLowerCase().includes(targetStr.toLowerCase());
                break;
            case 'greater_than':
                result = parseFloat(normalizedAnswer) > parseFloat(targetValue);
                break;
            case 'less_than':
                result = parseFloat(normalizedAnswer) < parseFloat(targetValue);
                break;
            default:
                result = answerStr === targetStr;
        }
        
        console.log('Condition result:', result);
        return result;
    }

    /**
     * หา index ของหน้าจาก page ID หรือ index
     */
    function getPageIndexById(pageId) {
        if (!state.pages) {
            console.log('state.pages is null/undefined');
            return -1;
        }
        
        console.log('Looking for pageId:', pageId);
        
        // ถ้า pageId เป็นตัวเลข (string) ให้ใช้เป็น index โดยตรง
        const asNumber = parseInt(pageId, 10);
        if (!isNaN(asNumber) && asNumber >= 0 && asNumber < state.pages.length) {
            console.log('Using as direct index:', asNumber);
            return asNumber;
        }
        
        // Fallback: หาด้วย ID ตรงๆ
        let index = state.pages.findIndex(p => p.id === pageId);
        
        // ถ้าหาไม่เจอ ลองหาด้วย title
        if (index === -1) {
            index = state.pages.findIndex(p => p.title === pageId || p.name === pageId);
        }
        
        console.log('Found index:', index);
        return index;
    }

    /**
     * รวบรวมคำตอบจากหน้าปัจจุบันใน preview
     * @returns {Object} - object ของ { elementId: answer }
     */
    function collectPreviewAnswers() {
        const answers = {};
        const form = document.getElementById('previewForm');
        if (!form) return answers;
        
        // Collect radio answers - ใช้ value attribute โดยตรง
        form.querySelectorAll('input[type="radio"]:checked').forEach(input => {
            const name = input.name;
            if (name) {
                // ใช้ value attribute ที่เราใส่ไว้
                answers[name] = input.value;
            }
        });
        
        // Collect select answers
        form.querySelectorAll('select').forEach(select => {
            const name = select.name || select.id;
            if (name && select.value) {
                answers[name] = select.value;
            }
        });
        
        // Collect checkbox answers (multiple values) - ใช้ value attribute
        const checkboxGroups = {};
        form.querySelectorAll('input[type="checkbox"]:checked').forEach(input => {
            const name = input.name;
            if (name) {
                if (!checkboxGroups[name]) {
                    checkboxGroups[name] = [];
                }
                checkboxGroups[name].push(input.value);
            }
        });
        
        Object.assign(answers, checkboxGroups);
        
        // Debug log
        console.log('Collected answers:', answers);
        
        return answers;
    }

    /**
     * ตรวจสอบ skip logic สำหรับหน้าปัจจุบันและหาหน้าถัดไป
     * @returns {number|string|null} - page index, '__submit__', หรือ null
     */
    function evaluatePageSkipLogic() {
        const pages = getPreviewPages();
        const currentPage = pages[previewIndex];
        
        console.log('=== Evaluating Skip Logic ===');
        console.log('Current page index:', previewIndex);
        console.log('Current page:', currentPage);
        
        if (!currentPage || !currentPage.elements) {
            console.log('No current page or elements');
            return null;
        }
        
        const answers = collectPreviewAnswers();
        console.log('All answers:', answers);
        
        /**
         * ฟังก์ชันช่วยตรวจสอบ skip rules ของ element
         * @returns {number|string|null} - page index, '__submit__', หรือ null ถ้าไม่มี rule ที่ตรง
         */
        function checkElementSkipRules(el, elementId) {
            console.log('Checking element:', elementId, 'skipRules:', el.skipRules);
            
            if (!el.skipRules || el.skipRules.length === 0) return null;
            
            // ค้นหาคำตอบ - ลองหาทั้ง id ปกติและ id ที่มี prefix ของ panel
            let elementAnswer = answers[elementId] || answers[el.id] || answers[el.name];
            
            // ถ้าหาไม่เจอโดยตรง ลองหาจาก pattern ที่เป็น panel child (parentId_instanceIdx_childId)
            if (elementAnswer === undefined) {
                for (const key of Object.keys(answers)) {
                    // ตรวจสอบว่า key ลงท้ายด้วย _childId
                    if (key.endsWith('_' + el.id) || key.includes('_' + el.id + '_')) {
                        elementAnswer = answers[key];
                        console.log('Found panel child answer for', el.id, ':', elementAnswer, 'from key:', key);
                        break;
                    }
                }
            }
            
            console.log('Element answer for', el.id, ':', elementAnswer);
            
            if (elementAnswer === undefined || elementAnswer === '') return null;
            
            const targetPageId = evaluateSkipLogic(el, elementAnswer);
            console.log('Target page ID:', targetPageId);
            
            if (targetPageId) {
                if (targetPageId === '__submit__') {
                    return '__submit__';
                }
                
                const targetIndex = getPageIndexById(targetPageId);
                console.log('Target index:', targetIndex);
                if (targetIndex !== -1 && targetIndex !== previewIndex) {
                    return targetIndex;
                }
            }
            
            return null;
        }
        
        // Check each element on current page for skip rules (รวมถึง panel elements)
        for (const el of currentPage.elements) {
            // ตรวจสอบ element หลัก
            const result = checkElementSkipRules(el, el.id);
            if (result !== null) return result;
            
            // ถ้าเป็น panel (paneldynamic) ให้ตรวจสอบ child elements ด้วย
            if (el.type === 'paneldynamic' && el.templateElements && Array.isArray(el.templateElements)) {
                const panelCount = el.panelCount || 1;
                for (let pi = 0; pi < panelCount; pi++) {
                    for (const child of el.templateElements) {
                        const childId = `${el.id}_${pi}_${child.id}`;
                        const childResult = checkElementSkipRules(child, childId);
                        if (childResult !== null) return childResult;
                    }
                }
            }
        }
        
        console.log('No skip logic matched, returning null');
        return null;
    }

    // Make functions available globally for use in other scripts
    // preview-logic.blade.php จะเรียกใช้ evaluatePageSkipLogic()
    window.renderSkipLogicUI = renderSkipLogicUI;
    window.evaluateSkipLogic = evaluateSkipLogic;
    window.evaluatePageSkipLogic = evaluatePageSkipLogic;
    window.supportsSkipLogic = supportsSkipLogic;
    window.collectPreviewAnswers = collectPreviewAnswers;
</script>
